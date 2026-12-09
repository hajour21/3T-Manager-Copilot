<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Http\Requests\Api\V1\AdminUserRequest;
use App\Models\Agency;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

final class AdminUserController
{
    public function index(Request $request): JsonResponse
    {
        $users = User::query()->select(['id', 'name', 'email', 'role', 'agency_id', 'is_active', 'created_at'])->orderBy('name')->paginate(min((int) $request->input('per_page', 25), 100));

        return ApiResponse::success(['items' => $users->items()], (string) $request->attributes->get('request_id'));
    }

    public function agencies(Request $request): JsonResponse
    {
        $agencies = Agency::query()->select(['id', 'nom', 'ville'])->orderBy('nom')->get();

        return ApiResponse::success(['items' => $agencies->all()], (string) $request->attributes->get('request_id'));
    }

    public function store(AdminUserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['role'] ??= UserRole::MANAGER->value;
        $this->validateAgencyRole($data);
        $user = User::query()->create([...$data, 'password' => Hash::make($data['password']), 'is_active' => $data['is_active'] ?? true]);

        return ApiResponse::success(['user' => $this->safe($user)], (string) $request->attributes->get('request_id'), 201);
    }

    public function update(AdminUserRequest $request, int $id): JsonResponse
    {
        $user = User::query()->findOrFail($id);
        $data = $request->validated();
        $this->validateAgencyRole($data, $user);
        $this->guardLastAdmin($user, $data);
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->forceFill($data)->save();

        return ApiResponse::success(['user' => $this->safe($user->refresh())], (string) $request->attributes->get('request_id'));
    }

    public function status(Request $request, int $id): JsonResponse
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $user = User::query()->findOrFail($id);
        if ($user->is($request->user()) && ! $data['is_active']) {
            return ApiResponse::error('SELF_DEACTIVATION_FORBIDDEN', 'Vous ne pouvez pas désactiver votre propre compte.', (string) $request->attributes->get('request_id'), 422);
        }
        $this->guardLastAdmin($user, $data);
        $user->forceFill(['is_active' => $data['is_active']])->save();

        return ApiResponse::success(['user' => $this->safe($user->refresh())], (string) $request->attributes->get('request_id'));
    }

    private function validateAgencyRole(array $data, ?User $user = null): void
    {
        $role = $data['role'] ?? $user?->role;
        if ($role === UserRole::MANAGER->value && empty($data['agency_id']) && $user?->agency_id === null) {
            abort(422, 'Un manager doit être associé à une agence.');
        }
        if ($role === UserRole::ADMIN->value && array_key_exists('agency_id', $data) && $data['agency_id'] !== null) {
            abort(422, 'Un administrateur ne peut pas être associé à une agence.');
        }
        $agencyId = $data['agency_id'] ?? $user?->agency_id;
        if ($agencyId !== null && ! Agency::query()->whereKey($agencyId)->exists()) {
            abort(422, 'L’agence indiquée n’existe pas.');
        }
    }

    private function guardLastAdmin(User $user, array $data): void
    {
        $becomesInactive = array_key_exists('is_active', $data) && ! (bool) $data['is_active'];
        $becomesManager = ($data['role'] ?? $user->role) !== UserRole::ADMIN->value;
        if ($user->role === UserRole::ADMIN->value && ($becomesInactive || $becomesManager)
            && User::query()->where('role', UserRole::ADMIN->value)->where('is_active', true)->count() <= 1) {
            abort(422, 'Le dernier administrateur actif doit être conservé.');
        }
    }

    private function safe(User $user): array
    {
        return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role, 'agency_id' => $user->agency_id, 'is_active' => (bool) $user->is_active];
    }
}
