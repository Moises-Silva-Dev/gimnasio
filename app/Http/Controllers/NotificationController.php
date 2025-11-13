<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Gym;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notifications = Notification::with(['gym', 'user'])
            ->paginate(15);

        return Inertia::render('Security/Notification/Index', [
            'notifications' => $notifications,
            'titulo' => 'Notificaciones',
            'routeName' => 'notifications.',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gyms = Gym::all();
        $users = User::all();

        return Inertia::render('Security/Notification/Create', [
            'titulo' => 'Crear Notificación',
            'routeName' => 'notifications.',
            'gyms' => $gyms,
            'users' => $users,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gym_id' => 'required|exists:gyms,id',
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:email,whatsapp,system',
            'read' => 'boolean',
        ]);

        Notification::create($validated);

        return redirect()->route('notifications.index')
            ->with('success', 'Notificación creada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Notification $notification)
    {
        $notification->load(['gym', 'user']);

        return Inertia::render('Security/Notification/Show', [
            'notification' => $notification,
            'titulo' => 'Detalles de Notificación',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notification $notification)
    {
        $notification->load(['gym', 'user']);
        $gyms = Gym::all();
        $users = User::all();

        return Inertia::render('Security/Notification/Edit', [
            'notification' => $notification,
            'titulo' => 'Editar Notificación',
            'routeName' => 'notifications.',
            'gyms' => $gyms,
            'users' => $users,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notification $notification)
    {
        $validated = $request->validate([
            'gym_id' => 'required|exists:gyms,id',
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:email,whatsapp,system',
            'read' => 'boolean',
        ]);

        $notification->update($validated);

        return redirect()->route('notifications.index')
            ->with('success', 'Notificación actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()->route('notifications.index')
            ->with('success', 'Notificación eliminada exitosamente');
    }
}
