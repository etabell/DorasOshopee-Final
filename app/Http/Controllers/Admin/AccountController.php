<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    // 1. List all accounts with pagination
    public function index(Request $request)
    {
        // Build the query
        $query = DB::table('users')
            ->leftJoin('Employees', 'users.EmployeeID', '=', 'Employees.EmployeeID')
            ->select(
                'users.UserID',
                'users.email as Email',
                'users.Role as UserRole',
                'users.created_at',
                'users.updated_at',
                'Employees.EmployeeID',
                'Employees.EmployeeFName',
                'Employees.EmployeeLName',
                'Employees.EmployeeMName',
                'Employees.Role as EmployeeRole',
                'Employees.EmployeeStatus'
            );

        // Apply role filter
        if ($request->has('role') && is_array($request->role) && count($request->role) > 0) {
            $query->whereIn('users.Role', $request->role);
        }

        // Apply status filter based on employee status
        // For linked accounts: use employee status
        // For external accounts: default to 'Active' (you can add a status field to users table later)
        if ($request->has('status') && is_array($request->status) && count($request->status) > 0) {
            $query->where(function($q) use ($request) {
                // For accounts linked to employees, filter by employee status
                $q->where(function($subQ) use ($request) {
                    $subQ->whereNotNull('users.EmployeeID')
                         ->whereIn('Employees.EmployeeStatus', $request->status);
                });
                
                // For external accounts (no employee linked), include them if 'Active' is selected
                // (since external accounts don't have a status field, we treat them as Active by default)
                if (in_array('Active', $request->status)) {
                    $q->orWhereNull('users.EmployeeID');
                }
            });
        }

        // Apply search filter
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('users.email', 'like', "%{$search}%")
                  ->orWhere('Employees.EmployeeFName', 'like', "%{$search}%")
                  ->orWhere('Employees.EmployeeLName', 'like', "%{$search}%")
                  ->orWhere('Employees.EmployeeMName', 'like', "%{$search}%");
            });
        }

        // Apply sorting - only for UserID
        $sortColumn = $request->get('sort', 'UserID');
        $sortDirection = $request->get('direction', 'asc');
        
        // Only allow sorting by UserID
        if ($sortColumn === 'UserID') {
            $query->orderBy('users.UserID', $sortDirection);
        } else {
            // Default sorting
            $query->orderByDesc('users.Role')
                  ->orderBy('Employees.EmployeeLName')
                  ->orderBy('Employees.EmployeeFName');
        }

        // Paginate with query string preservation
        $accounts = $query->paginate(3)->withQueryString();

        // Transform the items in the paginator
        $transformedAccounts = $accounts->getCollection()->transform(function ($acc) {
            $middle = $acc->EmployeeMName ? trim($acc->EmployeeMName) . ' ' : '';
            $fullName = trim("{$acc->EmployeeFName} {$middle}{$acc->EmployeeLName}");

            $acc->FullName = $fullName ?: '— (No Employee Linked)';
            $acc->Username = $acc->Email ?? '—';
            $acc->Role = $acc->UserRole;
            
            // Set account status: use employee status if linked, otherwise default to 'Active'
            $acc->Status = $acc->EmployeeID ? ($acc->EmployeeStatus ?? 'Active') : 'Active';

            return $acc;
        });

        // Set the transformed collection back to the paginator
        $accounts->setCollection($transformedAccounts);

        // Get employees for dropdown - Only Cashier and Admin employees
        $allEmployees = DB::table('Employees')
            ->whereIn('Role', ['Cashier', 'Admin'])
            ->select(
                'EmployeeID', 
                'EmployeeFName', 
                'EmployeeLName', 
                'EmployeeMName',
                'Role'
            )
            ->orderBy('EmployeeLName')
            ->get();

        // Get employees with existing accounts
        $employeesWithAccounts = DB::table('users')
            ->whereNotNull('EmployeeID')
            ->pluck('EmployeeID')
            ->toArray();

        return view('admin.accounts', compact('accounts', 'allEmployees', 'employeesWithAccounts'));
    }

    // ... rest of the controller methods remain the same ...
    // 2. Show single account (View Details)
    public function show($id)
    {
        $account = DB::table('users')
            ->leftJoin('Employees', 'users.EmployeeID', '=', 'Employees.EmployeeID')
            ->where('users.UserID', $id)
            ->select(
                'users.*',
                'Employees.EmployeeFName',
                'Employees.EmployeeLName',
                'Employees.EmployeeMName',
                'Employees.EmployeeID',
                'Employees.Role as EmployeeRole'
            )
            ->first();

        if (!$account) {
            return redirect()->route('admin.accounts')->with('error', 'Account not found.');
        }

        $account->FullName = trim("{$account->EmployeeFName} " . ($account->EmployeeMName ? $account->EmployeeMName . ' ' : '') . "{$account->EmployeeLName}") 
            ?: '— (No Employee Linked)';

        return view('admin.accounts.show', compact('account'));
    }

    // 3. Show edit form
    public function edit($id)
    {
        $account = DB::table('users')
            ->leftJoin('Employees', 'users.EmployeeID', '=', 'Employees.EmployeeID')
            ->where('users.UserID', $id)
            ->select(
                'users.*', 
                'Employees.EmployeeID as EmpID', 
                'Employees.EmployeeFName', 
                'Employees.EmployeeLName', 
                'Employees.EmployeeMName',
                'Employees.Role as EmployeeRole'
            )
            ->first();

        $employees = DB::table('Employees')
            ->select('EmployeeID', 'EmployeeFName', 'EmployeeLName', 'EmployeeMName', 'Role')
            ->orderBy('EmployeeLName')
            ->get();

        if (!$account) {
            return redirect()->route('admin.accounts')->with('error', 'Account not found.');
        }

        return view('admin.accounts.edit', compact('account', 'employees'));
    }

    // 4. Update account
    public function update(Request $request, $id)
    {
        $request->validate([
            'email'        => 'required|email|unique:users,email,' . $id . ',UserID',
            'role'         => 'required|in:Admin,Cashier',
            'employee_id'  => 'nullable|exists:Employees,EmployeeID',
            'password'     => 'nullable|min:6',
        ]);

        $data = [
            'email'       => $request->email,
            'Role'        => $request->role,
            'EmployeeID'  => $request->employee_id ?: null,
            'updated_at'  => now(),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('users')->where('UserID', $id)->update($data);

        return redirect()->route('admin.accounts')->with('success', 'Account updated successfully!');
    }

    // 5. Delete account
    public function destroy($id)
    {
        $user = DB::table('users')->where('UserID', $id)->first();

        if (!$user) {
            return redirect()->route('admin.accounts')->with('error', 'Account not found.');
        }

        // Prevent deleting your own account (optional safety)
        if (auth()->id() == $id) {
            return redirect()->route('admin.accounts')->with('error', 'You cannot delete your own account!');
        }

        DB::table('users')->where('UserID', $id)->delete();

        return redirect()->route('admin.accounts')->with('success', 'Account deleted permanently.');
    }

    // 6. Store new account
    public function store(Request $request)
    {
        $request->validate([
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'role'         => 'required|in:Admin,Cashier',
            'employee_id'  => 'required|exists:Employees,EmployeeID',
        ]);

        // Check if employee already has an account
        $existingAccount = DB::table('users')->where('EmployeeID', $request->employee_id)->first();
        if ($existingAccount) {
            return redirect()->route('admin.accounts')->with('error', 'This employee already has an account.');
        }

        // Check if employee has valid Role (Cashier or Admin)
        $employee = DB::table('Employees')->where('EmployeeID', $request->employee_id)->first();
        if (!$employee) {
            return redirect()->route('admin.accounts')->with('error', 'Employee not found.');
        }

        // Check if employee Role is Cashier or Admin
        if (!in_array($employee->Role, ['Cashier', 'Admin'])) {
            return redirect()->route('admin.accounts')->with('error', 'Only employees with Cashier or Admin Role can have accounts.');
        }

        // Generate UserID (e.g., USR001)
        $lastUser = DB::table('users')->orderBy('UserID', 'desc')->first();
        if ($lastUser) {
            $lastId = (int) substr($lastUser->UserID, 3);
            $newId = 'USR' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newId = 'USR001';
        }

        DB::table('users')->insert([
            'UserID'      => $newId,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'Role'        => $request->role,
            'EmployeeID'  => $request->employee_id,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // Redirect to last page if requested
        if ($request->has('redirect_page') && $request->redirect_page === 'last') {
            $lastPage = ceil(DB::table('users')->count() / 3); // 3 is the pagination per_page value
            return redirect()->route('admin.accounts', ['page' => $lastPage])->with('success', 'New account created successfully!');
        }

        return redirect()->route('admin.accounts')->with('success', 'New account created successfully!');
    }
}