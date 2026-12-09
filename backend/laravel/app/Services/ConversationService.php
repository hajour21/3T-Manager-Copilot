<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ConversationService
{
    public function create(?string $title = null, ?User $user = null): Conversation
    {
        $user ??= $this->authenticatedUser();

        return Conversation::query()->create([
            'id' => (string) Str::uuid(), 'title' => $title ?: 'Nouvelle conversation',
            'user_id' => $user?->getAuthIdentifier(), 'session_id' => $user === null ? $this->sessionId() : null,
        ]);
    }

    public function list(int $perPage = 20, ?User $user = null): LengthAwarePaginator
    {
        return $this->owned($user)->latest('updated_at')->paginate(min($perPage, 100));
    }

    public function findOwned(string $id, ?User $user = null): Conversation
    {
        $conversation = $this->owned($user)->with('messages')->find($id);
        if ($conversation === null) {
            throw new NotFoundHttpException('Conversation introuvable.');
        }

        return $conversation;
    }

    public function rename(string $id, string $title, ?User $user = null): Conversation
    {
        $conversation = $this->findOwned($id, $user);
        $conversation->update(['title' => $title]);

        return $conversation->refresh();
    }

    public function delete(string $id, ?User $user = null): void
    {
        $this->findOwned($id, $user)->delete();
    }

    private function owned(?User $user = null): Builder
    {
        $query = Conversation::query();
        $user ??= $this->authenticatedUser();

        return $user !== null
            ? $query->where('user_id', $user->getAuthIdentifier())
            : $query->whereNull('user_id')->where('session_id', $this->sessionId());
    }

    private function sessionId(): ?string
    {
        return request()->hasSession() ? request()->session()->getId() : null;
    }

    private function authenticatedUser(): ?User
    {
        return Auth::guard('sanctum')->user() ?? Auth::guard('web')->user() ?? request()->user();
    }
}
