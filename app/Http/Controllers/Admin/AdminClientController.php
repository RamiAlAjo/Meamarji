<?php
// app/Http/Controllers/Admin/AdminClientController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminClientController extends Controller
{
    private const UPLOAD_PATH = 'uploads/clients';

    public function index()
    {
        $clients = Client::ordered()->get();
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_title_en' => 'required|string|max:255',
            'client_title_ar' => 'required|string|max:255',
            'client_image'    => 'required|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'sort_order'      => 'nullable|integer|min:0',
        ]);

        $path = $this->uploadImage($request->file('client_image'));

        Client::create([
            'client_title_en' => $request->client_title_en,
            'client_title_ar' => $request->client_title_ar,
            'client_image'    => $path,
            'sort_order'      => $request->filled('sort_order') ? $request->sort_order : 0,
        ]);

        return redirect()->route('admin.client.index')
                         ->with('success', 'Client added successfully.');
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'client_title_en' => 'required|string|max:255',
            'client_title_ar' => 'required|string|max:255',
            'client_image'    => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'sort_order'      => 'nullable|integer|min:0',
        ]);

        $data = [
            'client_title_en' => $request->client_title_en,
            'client_title_ar' => $request->client_title_ar,
            'sort_order'      => $request->filled('sort_order') ? $request->sort_order : $client->sort_order,
        ];

        if ($request->hasFile('client_image')) {
            $this->deleteOldImage($client->client_image);
            $data['client_image'] = $this->uploadImage($request->file('client_image'));
        }

        $client->update($data);

        return redirect()->route('admin.client.index')
                         ->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $this->deleteOldImage($client->client_image);
        $client->delete();

        return redirect()->route('admin.client.index')
                         ->with('success', 'Client deleted successfully.');
    }

    // ——————————————————————————————————————————————————
    // Helper: Upload image to public/uploads/clients/
    // ——————————————————————————————————————————————————
    private function uploadImage($file)
    {
        $uploadPath = public_path(self::UPLOAD_PATH);
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $filename);

        return self::UPLOAD_PATH . '/' . $filename;
    }

    // ——————————————————————————————————————————————————
    // Helper: Delete old image
    // ——————————————————————————————————————————————————
    private function deleteOldImage($path)
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}