<div class="dropdown" id="notifDropdown">
    <button class="admin-icon-btn position-relative" data-bs-toggle="dropdown"
            data-bs-auto-close="outside"
            aria-label="Notifications" aria-haspopup="true"
            style="position: relative;">
        <i class="fas fa-bell"></i>
        @if($unreadCount > 0)
        <span class="badge bg-gold text-dark" style="
            position: absolute;
            top: -8px;
            right: -8px;
            min-width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0 6px;
        " wire:key="badge-{{ $unreadCount }}">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
        @endif
    </button>
    
    <div class="dropdown-menu dropdown-menu-end notifications-dropdown-custom" style="min-width: 420px; max-width: 420px;">
        <!-- Header -->
        <div class="notif-header-custom">
            <div style="flex: 1;">
                <h6 style="margin: 0; font-size: 1rem; font-weight: 700; color: var(--dn-text); letter-spacing: 0.05em;">
                    NOTIFICATIONS
                </h6>
            </div>
            @if($unreadCount > 0)
            <button wire:click="markAllRead" class="notif-mark-all-custom" title="Mark all as read">
                <i class="fas fa-check-double"></i>
            </button>
            @endif
        </div>

        @if(empty($notifications))
        <div class="notif-empty-custom">
            <i class="fas fa-inbox" style="font-size: 2.5rem; margin-bottom: 0.75rem; opacity: 0.5;"></i>
            <p style="margin: 0; color: var(--dn-text-muted); font-size: 0.9rem;">No notifications yet</p>
        </div>
        @else
        <div class="notif-list-custom">
            @foreach($notifications as $notif)
            <div class="notif-item-custom {{ !$notif['is_read'] ? 'unread' : '' }}">
                {{-- Icon --}}
                <div class="notif-icon-custom">
                    @php
                        $iconClass = 'fa-bell';
                        
                        if (str_contains($notif['type'] ?? '', 'contact')) {
                            $iconClass = 'fa-envelope';
                        } elseif (str_contains($notif['type'] ?? '', 'project')) {
                            $iconClass = 'fa-briefcase';
                        } elseif (str_contains($notif['type'] ?? '', 'question')) {
                            $iconClass = 'fa-circle-question';
                        } elseif (str_contains($notif['type'] ?? '', 'newsletter')) {
                            $iconClass = 'fa-envelope-open';
                        }
                    @endphp
                    <i class="fas {{ $iconClass }}"></i>
                </div>
                
                {{-- Content --}}
                <div class="notif-content-custom">
                    <div class="notif-title-custom">
                        {{ $notif['title'] ?? ucwords(str_replace('_', ' ', $notif['type'] ?? 'Notification')) }}
                        @if(!$notif['is_read'])
                        <span class="notif-unread-dot"></span>
                        @endif
                    </div>
                    <div class="notif-message-custom">
                        {{ $notif['message'] ?? 'New notification' }}
                    </div>
                    <div class="notif-time-custom">
                        @php
                            try {
                                $createdAt = \Carbon\Carbon::parse($notif['created_at']);
                                echo $createdAt->diffForHumans();
                            } catch (\Exception $e) {
                                echo 'Just now';
                            }
                        @endphp
                    </div>
                </div>
                
                {{-- Actions --}}
                <div class="notif-actions-custom">
                    @php
                        $actionUrl = route('dashboard');
                        $notificationType = $notif['type'] ?? '';
                        
                        try {
                            if (str_contains($notificationType, 'contact')) {
                                $actionUrl = route('admin.inquiries.contact.index');
                            } elseif (str_contains($notificationType, 'project')) {
                                $actionUrl = route('admin.inquiries.project.index');
                            } elseif (str_contains($notificationType, 'question')) {
                                $actionUrl = route('admin.inquiries.questions.index');
                            }
                        } catch (\Exception $e) {
                            $actionUrl = route('dashboard');
                        }
                    @endphp
                    
                    <a href="{{ $actionUrl }}" class="notif-view-btn" title="View">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <button wire:click="deleteNotification({{ $notif['id'] }})" class="notif-delete-btn" title="Delete">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<style>
:root {
    --dn-dark: #0A0A0A;
    --dn-text: #e8dcc8;
    --dn-text-muted: #b8a888;
    --dn-gold: #C9A96E;
    --dn-card-bg: #1a1a1a;
}

/* Notifications Dropdown Container */
.notifications-dropdown-custom {
    background-color: var(--dn-card-bg) !important;
    border: 1px solid rgba(201, 169, 110, 0.2) !important;
    border-radius: 0.5rem !important;
    padding: 0 !important;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5) !important;
    overflow: hidden;
}

/* Header */
.notif-header-custom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid rgba(201, 169, 110, 0.15);
    background: linear-gradient(135deg, rgba(201, 169, 110, 0.08) 0%, rgba(201, 169, 110, 0.04) 100%);
}

.notif-mark-all-custom {
    background: none;
    border: 1px solid rgba(201, 169, 110, 0.3);
    color: var(--dn-gold);
    width: 32px;
    height: 32px;
    border-radius: 0.375rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    font-size: 0.85rem;
}

.notif-mark-all-custom:hover {
    background-color: rgba(201, 169, 110, 0.15);
    border-color: rgba(201, 169, 110, 0.5);
}

/* Empty State */
.notif-empty-custom {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 2rem;
    text-align: center;
    color: var(--dn-text-muted);
}

/* List */
.notif-list-custom {
    max-height: 420px;
    overflow-y: auto;
    overflow-x: hidden;
}

.notif-list-custom::-webkit-scrollbar {
    width: 6px;
}

.notif-list-custom::-webkit-scrollbar-track {
    background: rgba(201, 169, 110, 0.05);
}

.notif-list-custom::-webkit-scrollbar-thumb {
    background: rgba(201, 169, 110, 0.2);
    border-radius: 3px;
}

.notif-list-custom::-webkit-scrollbar-thumb:hover {
    background: rgba(201, 169, 110, 0.3);
}

/* Notification Item */
.notif-item-custom {
    display: flex;
    gap: 0.875rem;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid rgba(201, 169, 110, 0.08);
    transition: all 0.2s ease;
    background-color: transparent;
}

.notif-item-custom:hover {
    background-color: rgba(201, 169, 110, 0.06);
}

.notif-item-custom.unread {
    background-color: rgba(201, 169, 110, 0.08);
}

.notif-item-custom.unread:hover {
    background-color: rgba(201, 169, 110, 0.12);
}

.notif-item-custom:last-child {
    border-bottom: none;
}

/* Icon */
.notif-icon-custom {
    display: flex;
    align-items: flex-start;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    min-width: 2.5rem;
    border-radius: 0.375rem;
    background-color: rgba(201, 169, 110, 0.12);
    color: var(--dn-gold);
    font-size: 1rem;
    margin-top: 0.125rem;
}

.notif-item-custom.unread .notif-icon-custom {
    background-color: rgba(201, 169, 110, 0.2);
}

/* Content */
.notif-content-custom {
    flex: 1;
    min-width: 0;
}

.notif-title-custom {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--dn-text);
    margin-bottom: 0.375rem;
    line-height: 1.3;
}

.notif-unread-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    background-color: var(--dn-gold);
    border-radius: 50%;
    margin-left: 0.375rem;
    flex-shrink: 0;
}

.notif-message-custom {
    font-size: 0.85rem;
    color: var(--dn-text-muted);
    margin-bottom: 0.375rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    word-break: break-word;
}

.notif-time-custom {
    font-size: 0.75rem;
    color: rgba(201, 169, 110, 0.6);
}

/* Actions */
.notif-actions-custom {
    display: flex;
    gap: 0.5rem;
    flex-shrink: 0;
    opacity: 0;
    transition: opacity 0.2s ease;
    margin-top: 0.375rem;
}

.notif-item-custom:hover .notif-actions-custom {
    opacity: 1;
}

.notif-view-btn,
.notif-delete-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border: 1px solid rgba(201, 169, 110, 0.2);
    background: rgba(201, 169, 110, 0.08);
    color: var(--dn-gold);
    border-radius: 0.3rem;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 0.75rem;
    text-decoration: none;
}

.notif-view-btn:hover,
.notif-delete-btn:hover {
    background-color: rgba(201, 169, 110, 0.15);
    border-color: rgba(201, 169, 110, 0.4);
    color: var(--dn-gold);
}

.notif-delete-btn:active {
    transform: scale(0.95);
}

/* Badge */
.badge.bg-gold {
    background-color: var(--dn-gold) !important;
    color: var(--dn-dark) !important;
    font-weight: 700;
}

/* Scrollbar styling for Firefox */
.notif-list-custom {
    scrollbar-width: thin;
    scrollbar-color: rgba(201, 169, 110, 0.2) rgba(201, 169, 110, 0.05);
}
</style>

<script>
// Auto-refresh notifications every 5 seconds
document.addEventListener('livewire:initialized', () => {
    setInterval(() => {
        @this.call('loadNotifications');
    }, 5000);
});
</script>
