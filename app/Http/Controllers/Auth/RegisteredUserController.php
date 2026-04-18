<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Customer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'min:10', 'max:15', 'regex:/^(\+62|0)[0-9]{9,13}$/'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:supplier,customer'], // Validate role
        ]);

        DB::beginTransaction();
        
        try {
            // Create user with pending status
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'status' => 'pending', // Default status is pending
            ]);

            // Create supplier or customer record based on role
            if ($request->role === 'supplier') {
                // Generate supplier code: SUP-00001, SUP-00002, etc.
                $lastSupplier = Supplier::orderBy('id', 'desc')->first();
                $nextId = $lastSupplier ? $lastSupplier->id + 1 : 1;
                $code = 'SUP-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
                
                Supplier::create([
                    'user_id' => $user->id,
                    'code' => $code,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => null, // Will be filled later in profile
                    'status' => 'pending',
                ]);
            } elseif ($request->role === 'customer') {
                // Generate customer code: CUST-00001, CUST-00002, etc.
                $lastCustomer = Customer::orderBy('id', 'desc')->first();
                $nextId = $lastCustomer ? $lastCustomer->id + 1 : 1;
                $code = 'CUST-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
                
                Customer::create([
                    'user_id' => $user->id,
                    'code' => $code,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => null, // Will be filled later in profile
                    'status' => 'pending',
                ]);
            }

            DB::commit();

            event(new Registered($user));

            // DON'T auto-login user (because status is pending)
            // Auth::login($user); // Commented out

            // Redirect to login with status message
            return redirect()->route('login')->with('status', 
                'Registration successful! Your account is pending admin approval. You will be able to login once approved.'
            );

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withErrors([
                'email' => 'Registration failed: ' . $e->getMessage()
            ])->withInput();
        }
    }
}