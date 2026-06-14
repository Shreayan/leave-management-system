<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Authenticate a user by email + password and issue a Sanctum token.
     *
     * Returns ['token', 'must_change_password', 'role', 'employee_id', 'full_name'].
     *
     * Throws:
     *  - BusinessException AUTH_INVALID (401) — unknown email, inactive account, or
     *    wrong password. Deliberately the same message/code for all three so the
     *    response never reveals whether the email exists.
     */
    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->where('is_active', true)->first();

        if (! $user || ! Hash::check($password, $user->password_hash)) {
            throw new BusinessException('Invalid credentials', 'AUTH_INVALID', 401);
        }

        $user->load('employee');

        return [
            'token'                => $user->createToken('api')->plainTextToken,
            'must_change_password' => $user->must_change_password,
            'role'                 => $user->role,
            'employee_id'          => $user->employee_id,
            'full_name'            => $user->employee->full_name,
        ];
    }

    /**
     * Log the user out everywhere by revoking all of their API tokens.
     * Throws nothing.
     */
    public function logout(User $user): void
    {
        $user->tokens()->delete();
    }

    /**
     * Change the user's password after verifying the current one, and clear
     * the must_change_password flag (this is how first-login resets complete).
     *
     * Throws:
     *  - BusinessException AUTH_WRONG_PASSWORD (400) — current password does not match.
     */
    public function changePassword(User $user, string $currentPassword, string $newPassword): void
    {
        if (! Hash::check($currentPassword, $user->password_hash)) {
            throw new BusinessException('Current password is incorrect', 'AUTH_WRONG_PASSWORD', 400);
        }

        $user->password_hash = Hash::make($newPassword);
        $user->must_change_password = false;
        $user->save();
    }
}
