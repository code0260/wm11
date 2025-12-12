<?php

namespace App\Services;

use App\Models\Contact;

class ContactService
{
    /**
     * Get all contacts with pagination
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 10)
    {
        return Contact::orderBy('created_at', 'DESC')->paginate($perPage);
    }

    /**
     * Get recent contacts
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecent(int $limit = 5)
    {
        return Contact::latest()->take($limit)->get();
    }

    /**
     * Get new quote requests count (last 7 days)
     */
    public function getNewQuoteRequestsCount(): int
    {
        return Contact::where('created_at', '>=', now()->subDays(\App\Constants\Config::NEW_QUOTE_REQUESTS_DAYS))
            ->count();
    }

    /**
     * Get contact by ID
     */
    public function findById(int $id): ?Contact
    {
        return Contact::find($id);
    }

    /**
     * Create a new contact
     */
    public function create(array $data): Contact
    {
        return Contact::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'comment' => $data['comment'],
        ]);
    }

    /**
     * Delete contact
     */
    public function delete(Contact $contact): bool
    {
        return $contact->delete();
    }
}
