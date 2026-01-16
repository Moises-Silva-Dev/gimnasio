<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Gym;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use App\Mail\CustomNotificationMail;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $user = $request->user();
        $activeRole = session('active_role');

        $notifications = Notification::with(['gym', 'user'])
            // Filtrar por rol: Admin ve todas, Member solo las suyas
            ->when($activeRole !== 'Admin', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('message', 'like', "%{$search}%")
                      ->orWhere('type', 'like', "%{$search}%")
                      ->orWhereHas('gym', function ($gymQuery) use ($search) {
                          $gymQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(8)
            ->withQueryString();

        return Inertia::render('Security/Notification/Index', [
            'notifications' => $notifications,
            'titulo' => 'Notificaciones',
            'routeName' => 'notifications.',
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gyms = Gym::all();

        return Inertia::render('Security/Notification/Create', [
            'titulo' => 'Crear Notificación',
            'routeName' => 'notifications.',
            'gyms' => $gyms,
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

        $notification = Notification::create($validated);

        // Enviar email si el tipo es 'email'
        if ($notification->type === 'email') {
            try {
                $notification->load(['user', 'gym']);
                Mail::to($notification->user->email)
                    ->send(new CustomNotificationMail($notification));
            } catch (\Exception $e) {
                return redirect()->route('notifications.index')
                    ->with('error', 'Notificación creada pero hubo un error al enviar el email: ' . $e->getMessage());
            }
        }

        return redirect()->route('notifications.index')
            ->with('success', 'Notificación creada exitosamente' . ($notification->type === 'email' ? ' y email enviado' : '') . ' exitosamente');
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

        return Inertia::render('Security/Notification/Edit', [
            'notification' => $notification,
            'titulo' => 'Editar Notificación',
            'routeName' => 'notifications.',
            'gyms' => $gyms,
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
        
        // Enviar email si el tipo es 'email'
        if ($notification->type === 'email') {
            try {
                $notification->load(['user', 'gym']);
                Mail::to($notification->user->email)
                    ->send(new CustomNotificationMail($notification));
            } catch (\Exception $e) {
                return redirect()->route('notifications.index')
                    ->with('error', 'Notificación creada pero hubo un error al enviar el email: ' . $e->getMessage());
            }
        }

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
    /**
     * Get notifications for the authenticated user.
     */
    public function getUserNotifications(Request $request)
    {
        $user = $request->user();
        
        $notifications = Notification::where('user_id', $user->id)
            ->with(['gym'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $unreadCount = Notification::where('user_id', $user->id)
            ->where('read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(Notification $notification)
    {
        // Verificar que la notificación pertenece al usuario autenticado
        if ($notification->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->update(['read' => true]);

        return response()->json(['success' => true]);
    }
}
