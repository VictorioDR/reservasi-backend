<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

/**
 * @OA\Tag(
 *     name="Authentication",
 *     description="Endpoints for login, register, forgot password, reset, token refresh, and profile"
 * )
 */
class AuthController extends Controller
{
    public function __construct()
    {
        auth()->shouldUse("api");
    }

    /**
     * @OA\Post(
     *     path="/api/auth/register",
     *     tags={"Authentication"},
     *     summary="Register a new user",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "email", "password", "password_confirmation"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", example="john@example.com"),
     *             @OA\Property(property="password", type="string", example="secret123"),
     *             @OA\Property(property="password_confirmation", type="string", example="secret123")
     *         )
     *     ),
     *     @OA\Responses(response=201, description="User registered")
     * )
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:6|confirmed",
        ]);

        $user = User::create($validated);

        $token = JWTAuth::fromUser($user);

        return response()->json([
            "status" => true,
            "message" => "User registered successfully",
            "user" => new UserResource($user),
            "token" => $token,
        ], 201);
    }

    /**
     * @OA\Post(
     *     path="/api/auth/login",
     *     tags={"Authentication"},
     *     summary="Login via email or username",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="string", example="john@example.com"),
     *             @OA\Property(property="username", type="string", example="user_ab12cd34"),
     *             @OA\Property(property="password", type="string", example="secret123")
     *         )
     *     ),
     *     @OA\Responses(response=200, description="Login successful"),
     *     @OA\Responses(response=401, description="Invalid credentials")
     * )
     */
    public function login(Request $request)
    {
        $request->validate([
            "password" => "required|string",
            "email" => "nullable|email",
            "username" => "nullable|string",
        ]);

        $credentials = [];

        if ($request->filled("email")) {
            $credentials = ["email" => $request->email, "password" => $request->password];
        } elseif ($request->filled("username")) {
            $credentials = ["username" => $request->username, "password" => $request->password];
        } else {
            return response()->json([
                "status" => false,
                "message" => "Email or username is required"
            ], 422);
        }

        try {
            if (! $token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    "status" => false,
                    "message" => "Invalid credentials"
                ], 401);
            }
        } catch (JWTException $e) {
            return response()->json([
                "status" => false,
                "message" => "Could not create token"
            ], 500);
        }

        return response()->json([
            "status" => true,
            "message" => "Login successful",
            "user" => new UserResource(auth()->user()),
            "token" => $token
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/auth/refresh",
     *     tags={"Authentication"},
     *     summary="Refresh JWT token",
     *     security={{"bearerAuth":{}}},
     *     @OA\Responses(response=200, description="Token refreshed")
     * )
     */
    public function refresh()
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());

            return response()->json([
                "status" => true,
                "message" => "Token refreshed",
                "token" => $newToken
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                "status" => false,
                "message" => "Could not refresh token"
            ], 401);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/auth/logout",
     *     tags={"Authentication"},
     *     summary="Logout user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Responses(response=200, description="Logged out")
     * )
     */
    public function logout()
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (\Throwable $e) {}

        return response()->json([
            "status" => true,
            "message" => "Successfully logged out"
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/auth/me",
     *     tags={"Authentication"},
     *     summary="Get current authenticated user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Responses(response=200, description="User info")
     * )
     */
    public function me()
    {
        return response()->json([
            "status" => true,
            "message" => "Current user data",
            "user" => new UserResource(auth()->user())
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/auth/forgot-password",
     *     tags={"Authentication"},
     *     summary="Send password reset email",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="string", example="john@example.com")
     *         )
     *     ),
     *     @OA\Responses(response=200, description="Reset link sent")
     * )
     */
    public function forgotPassword(Request $request)
    {
        $request->validate(["email" => "required|email"]);

        $status = Password::sendResetLink($request->only("email"));

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                "status" => true,
                "message" => "Password reset link sent"
            ]);
        }

        return response()->json([
            "status" => false,
            "message" => "Failed to send reset link"
        ], 400);
    }

    /**
     * @OA\Post(
     *     path="/api/auth/reset-password",
     *     tags={"Authentication"},
     *     summary="Reset password using token",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="string", example="john@example.com"),
     *             @OA\Property(property="token", type="string", example="ABCD1234"),
     *             @OA\Property(property="password", type="string", example="newpassword123"),
     *             @OA\Property(property="password_confirmation", type="string", example="newpassword123")
     *         )
     *     ),
     *     @OA\Responses(response=200, description="Password reset successful")
     * )
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            "email" => "required|email",
            "token" => "required",
            "password" => "required|min:6|confirmed"
        ]);

        $status = Password::reset(
            $request->only("email", "password", "password_confirmation", "token"),
            function (User $user, $password) {
                $user->password = $password;
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                "status" => true,
                "message" => "Password has been reset"
            ]);
        }

        return response()->json([
            "status" => false,
            "message" => "Reset failed"
        ], 400);
    }
}
