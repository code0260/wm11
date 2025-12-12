<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ContactService;

class ContactController extends Controller
{
    public function __construct(
        private ContactService $contactService
    ) {}

    /**
     * Display a listing of contacts.
     */
    public function index($locale)
    {
        session(['contacts_last_read_at' => now()]);

        $contacts = $this->contactService->getAllPaginated(10);

        return view('admin.contacts', compact('contacts'));
    }

    /**
     * Remove the specified contact.
     */
    public function destroy($locale, $id)
    {
        $contact = $this->contactService->findById($id);

        if (! $contact) {
            return redirect()->route('admin.contacts', ['locale' => $locale])
                ->with('error', 'Contact not found!');
        }

        $this->contactService->delete($contact);

        return redirect()->route('admin.contacts', ['locale' => $locale])
            ->with('status', 'Contact deleted successfully!');
    }
}
