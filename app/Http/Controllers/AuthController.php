<?php

namespace App\Http\Controllers;

use App\Models\ToolsMaster;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Services\TenantService;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{ 
    protected $tenantService;

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

   
    
    
    //  public function login($customer_code = null)
    // {
    //     // URL me code nahi hai → default uni
    //     if ($customer_code === null) {
    //         $customerCode = 'uni';
    //     } else {
    //         // URL me code diya hai → exact value check karo
    //         $customerCode = trim($customer_code);

    //         if ($customerCode !== 'uni') {
    //             abort(404);
    //         }
    //     }

    //     return view('auth.client-code', [
    //         'customerCode' => $customerCode,
    //     ]);
    // }
    
     public function login($customer_code = null)
    {
        $customerCode = strtolower(trim($customer_code ?? 'uni'));

        return view('auth.login', [
            'authType' => 'basic',
            'clientCode' => $customerCode,
        ]);
    }


    // public function verifyClientCode(Request $request)
    // {
    //     $request->validate([
    //         'client_code' => 'required|string',
    //     ]);

    //     $customerCode = $request->client_code;

    //     $token = $this->tenantService->getAccessToken($customerCode);

    //     $tenant = $this->tenantService->getTenantConfig(
    //         $customerCode,
    //         $token
    //     );

    //     if (!$tenant) {
    //         return back()
    //             ->withInput()
    //             ->withErrors([
    //                 'client_code' => 'Invalid Client Code.',
    //             ]);
    //     }

    //     session([
    //         'client_code' => $customerCode,
    //         'tenant_config' => $tenant,
    //     ]);

    //     return redirect()->route('login.form');
    // }
    
    public function verifyClientCode(Request $request)
    {
        $request->validate([
            'client_code' => 'required|string',
        ]);

        $customerCode = strtolower(trim($request->client_code));

        $token = $this->tenantService->getAccessToken($customerCode);

        $tenant = $this->tenantService->getTenantConfig(
            $customerCode,
            $token
        );

        if (!$tenant) {
            return back()
                ->withInput()
                ->withErrors([
                    'client_code' => 'Invalid Client Code.',
                ]);
        }

        // Save verified client code and tenant
        session([
            'client_code' => $customerCode,
            'tenant_config' => $tenant,
        ]);

        // URL: /login/uni
        return redirect()->route('login.form', [
            'customer_code' => $customerCode,
        ]);
    }
    
    
    
    public function verifyClientCodeAjax(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_code' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'message' => 'Please enter a valid client code.',
            ], 422);
        }

        $customerCode = strtolower(trim($request->client_code));

        try {
            $token = $this->tenantService->getAccessToken($customerCode);

            $tenant = $this->tenantService->getTenantConfig(
                $customerCode,
                $token
            );

            if (empty($tenant['system_config']['db_name'])) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Invalid client configuration.',
                ], 422);
            }

            session([
                'client_code' => $customerCode,
                'tenant_config' => $tenant,
            ]);

            return response()->json([
                'valid' => true,
                'message' => 'Client code verified successfully.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            session()->forget(['client_code', 'tenant_config']);

            return response()->json([
                'valid' => false,
                'message' => 'Invalid client code. Please try again.',
            ], 422);
        }
    }

  
    
     public function showLogin($customer_code)
    {
        $sessionClientCode = session('client_code');

        if (!$sessionClientCode || !session()->has('tenant_config')) {
            return redirect()->route('login', [
                'customer_code' => $customer_code,
            ])->withErrors([
                'client_code' => 'Please verify Client Code first.',
            ]);
        }

        if (
            strtolower(trim($customer_code)) !==
            strtolower(trim($sessionClientCode))
        ) {
            session()->forget([
                'client_code',
                'tenant_config',
            ]);

            return redirect()->route('login', [
                'customer_code' => $customer_code,
            ])->withErrors([
                'client_code' => 'Invalid Client Code.',
            ]);
        }

        return view('auth.login', [
            'authType' => 'basic',
            'clientCode' => $sessionClientCode,
        ]);
    }

    // BASIC LOGIN
    // public function authenticate(Request $request)
    // {
    //     $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     $tenant = session('tenant_config');

    //     if (!$tenant) {
    //         return redirect()->route('login')->withErrors([
    //             'client_code' => 'Tenant configuration not found.',
    //         ]);
    //     }

    //     // Configure tenant connection
    //     $this->tenantService->configureTenant($tenant);

    //     $user = User::where('email', $request->email)->first();

    //     if (!$user) {
    //         return back()
    //             ->withInput($request->only('email'))
    //             ->withErrors([
    //                 'email' => 'User not found.',
    //             ]);
    //     }

    //     if (!Hash::check($request->password, $user->password)) {
    //         return back()
    //             ->withInput($request->only('email'))
    //             ->withErrors([
    //                 'password' => 'Invalid password.',
    //             ]);
    //     }

    //     // $remember = $request->boolean('remember');

    //     Auth::login($user);

    //     $request->session()->regenerate();

    //     return redirect()->route('dashboard.index');
    // }
    
    //   public function authenticate(Request $request)
    // {
    //     $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     $tenant = session('tenant_config');

    //     if (!$tenant) {
    //         return redirect()->route('login')
    //             ->withErrors([
    //                 'client_code' => 'Please enter Client Code first.',
    //             ]);
    //     }

    //     // Configure tenant before checking user
    //     $this->tenantService->configureTenant($tenant);

    //     $user = User::where('email', $request->email)->first();

    //     if (!$user) {
    //         return back()
    //             ->withInput($request->only('email'))
    //             ->withErrors([
    //                 'email' => 'User not found.',
    //             ]);
    //     }

    //     if (!Hash::check($request->password, $user->password)) {
    //         return back()
    //             ->withInput($request->only('email'))
    //             ->withErrors([
    //                 'password' => 'Invalid password.',
    //             ]);
    //     }

    //     Auth::login($user);

    //     $request->session()->regenerate();

    //     return redirect()->route('dashboard.index');
    // }
    
    //  public function authenticate(Request $request)
    // {
    //     $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     $tenant = session('tenant_config');

    //     if (!$tenant) {
    //         return redirect()->route('login')
    //             ->withErrors([
    //                 'client_code' => 'Please enter Client Code first.',
    //             ]);
    //     }

    //     // Configure tenant before checking user
    //     $this->tenantService->configureTenant($tenant);

    //     $user = User::where('email', $request->email)->first();

    //     if (!$user) {
    //         return back()
    //             ->withInput($request->only('email'))
    //             ->withErrors([
    //                 'email' => 'User not found.',
    //             ]);
    //     }

    //     if (!Hash::check($request->password, $user->password)) {
    //         return back()
    //             ->withInput($request->only('email'))
    //             ->withErrors([
    //                 'password' => 'Invalid password.',
    //             ]);
    //     }

    //     Auth::login($user);

    //     $request->session()->regenerate();

    //     return redirect()->route('dashboard.index');
    // }
    
    
     public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Get verified client code and tenant configuration from session
        $tenant = session('tenant_config');
        $sessionClientCode = session('client_code');

        // Get client code from login URL
        $routeClientCode = strtolower(
            trim((string) $request->route('customer_code'))
        );

        // Verify client code before authentication
        if (
            !$tenant ||
            !$sessionClientCode ||
            $routeClientCode === '' ||
            strtolower(trim($sessionClientCode)) !== $routeClientCode
        ) {
            return redirect()->route('login.default')
                ->withErrors([
                    'client_code' => 'Please verify your Client Code first.',
                ]);
        }

        try {
            // Configure tenant before checking user
            $this->tenantService->configureTenant($tenant);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'email' => 'User not found.',
                    ]);
            }

            if (!Hash::check($request->password, $user->password)) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'password' => 'Invalid password.',
                    ]);
            }

            Auth::login($user);

            // Regenerate session after successful login
            $request->session()->regenerate();

            return redirect()->route('dashboard.index');
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login.default')
                ->withErrors([
                    'client_code' => 'Unable to connect to the client database. Please verify your Client Code.',
                ]);
        }
    }
    

    // ✅ REDIRECT TO MICROSOFT
    public function redirectToMicrosoft()
    {

        $config = ToolsMaster::first();
        // dd($config);

        $url = "https://login.microsoftonline.com/" . $config->graph_tenant_id . "/oauth2/v2.0/authorize?" . http_build_query([
            'client_id' => $config->graph_client_id,
            'response_type' => 'code',
            'redirect_uri' => $config->graph_redirect_url,
            'response_mode' => 'query',
            'scope' => 'User.Read offline_access',
        ]);

        return redirect($url);
    }

    // ✅ MICROSOFT CALLBACK (FIXED PROPERLY)
    public function handleMicrosoftCallback(Request $request)
    {
        $code = $request->code;

        if (!$code) {
            return redirect()->route('login')->with('error', 'Login failed');
        }

        $config = ToolsMaster::first();

        // STEP 1: GET ACCESS TOKEN
        $response = Http::asForm()->post(
            "https://login.microsoftonline.com/" . $config->graph_tenant_id . "/oauth2/v2.0/token",
            [
                'client_id' => $config->graph_client_id,
                'client_secret' => $config->graph_client_secret_value,
                'code' => $code,
                'redirect_uri' => $config->graph_redirect_url,
                'grant_type' => 'authorization_code',
            ]
        );

        $token = $response->json();

        // dd($token);

        if (!isset($token['access_token'])) {
            return redirect()->route('login')->with('error', 'Token failed');
        }

        $accessToken = $token['access_token'];

        // 🔹 STEP 2: GET USER INFO
        $userResponse = Http::withToken($accessToken)
            ->get('https://graph.microsoft.com/v1.0/me');

        $msUser = $userResponse->json();

        if (!isset($msUser['mail']) && !isset($msUser['userPrincipalName'])) {
            return redirect()->route('login')->with('error', 'User fetch failed');
        }

        $email = $msUser['mail'] ?? $msUser['userPrincipalName'];

        // 🔹 STEP 3: CREATE OR LOGIN USER
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $msUser['displayName'] ?? 'Microsoft User',
                'password' => bcrypt(Str::random(16))
            ]
        );

        Auth::login($user);

        $loginType = $config->login_auth_type ?? 'basic';

        // ✅ store login type
        session(['login_type' => $loginType]);


        $token = $user->createToken('api-token')->plainTextToken;

        return redirect()->route('dashboard.index');
    }

    // ✅ LOGOUT (FIXED)
    // public function logout(Request $request)
    // {
    //     $loginType = session('login_type'); // 👈 important

    //     Auth::logout();

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     // ✅ Only logout from Microsoft if OAuth
    //     if ($loginType === 'oauth') {

    //         $config = ToolsMaster::first();

    //         $logoutUrl = "https://login.microsoftonline.com/" . $config->graph_tenant_id . "/oauth2/v2.0/logout?" . http_build_query([
    //             'post_logout_redirect_uri' => route('login')
    //         ]);

    //         return redirect($logoutUrl);
    //     }

    //     // ✅ normal logout
    //     return redirect()->route('login');
    // }


    public function logout(Request $request)
    {
        $loginType = session('login_type');
        $customerCode = session('client_code'); // Get before invalidate

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($loginType === 'oauth') {

            $config = ToolsMaster::first();

            return redirect(
                "https://login.microsoftonline.com/{$config->graph_tenant_id}/oauth2/v2.0/logout?" .
                    http_build_query([
                        'post_logout_redirect_uri' => route('login', [
                            'customer_code' => $customerCode
                        ])
                    ])
            );
        }

        return redirect()->route('login', [
            'customer_code' => $customerCode
        ]);
    }
}