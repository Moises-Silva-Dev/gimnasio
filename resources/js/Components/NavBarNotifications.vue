<script setup>
import { ref, computed, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import { mdiBell, mdiClose } from '@mdi/js'
import BaseIcon from '@/Components/BaseIcon.vue'
import axios from 'axios'

const notifications = ref([])
const unreadCount = ref(0)
const isOpen = ref(false)
const loading = ref(false)

const fetchNotifications = async () => {
  loading.value = true
  try {
    const response = await axios.get(route('notifications.user'))
    notifications.value = response.data.notifications
    unreadCount.value = response.data.unread_count
  } catch (error) {
    console.error('Error fetching notifications:', error)
  } finally {
    loading.value = false
  }
}

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
  if (isOpen.value && notifications.value.length === 0) {
    fetchNotifications()
  }
}

const markAsRead = async (notificationId) => {
  try {
    await axios.post(route('notifications.mark-read', notificationId))
    // Actualizar el estado local
    const notification = notifications.value.find(n => n.id === notificationId)
    if (notification && !notification.read) {
      notification.read = true
      unreadCount.value = Math.max(0, unreadCount.value - 1)
    }
  } catch (error) {
    console.error('Error marking notification as read:', error)
  }
}

const viewNotification = (notification) => {
  if (!notification.read) {
    markAsRead(notification.id)
  }
  router.visit(route('notifications.show', notification.id))
  isOpen.value = false
}

const viewAllNotifications = () => {
  router.visit(route('notifications.index'))
  isOpen.value = false
}

// Cerrar dropdown al hacer click fuera
const closeDropdown = (event) => {
  if (!event.target.closest('.notification-dropdown')) {
    isOpen.value = false
  }
}

onMounted(() => {
  fetchNotifications()
  document.addEventListener('click', closeDropdown)
})

// Actualizar cada 60 segundos
setInterval(fetchNotifications, 60000)
</script>

<template>
  <div class="notification-dropdown relative">
    <button
      @click.stop="toggleDropdown"
      class="flex items-center justify-center h-14 w-14 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors relative"
      :class="{ 'bg-gray-100 dark:bg-slate-700': isOpen }"
    >
      <BaseIcon :path="mdiBell" size="24" class="text-gray-700 dark:text-gray-300" />
      
      <!-- Badge de notificaciones no leídas -->
      <span
        v-if="unreadCount > 0"
        class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center"
      >
        {{ unreadCount > 9 ? '9+' : unreadCount }}
      </span>
    </button>

    <!-- Dropdown de notificaciones -->
    <transition
      enter-active-class="transition ease-out duration-100"
      enter-from-class="transform opacity-0 scale-95"
      enter-to-class="transform opacity-100 scale-100"
      leave-active-class="transition ease-in duration-75"
      leave-from-class="transform opacity-100 scale-100"
      leave-to-class="transform opacity-0 scale-95"
    >
      <div
        v-if="isOpen"
        class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-gray-200 dark:border-slate-700 z-50"
      >
        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-200 dark:border-slate-700 flex items-center justify-between">
          <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
            Notificaciones
            <span v-if="unreadCount > 0" class="text-blue-600 dark:text-blue-400">({{ unreadCount }})</span>
          </h3>
          <button
            @click.stop="isOpen = false"
            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
          >
            <BaseIcon :path="mdiClose" size="20" />
          </button>
        </div>

        <!-- Lista de notificaciones -->
        <div class="max-h-96 overflow-y-auto">
          <div v-if="loading" class="p-4 text-center text-gray-500 dark:text-gray-400">
            Cargando...
          </div>

          <div v-else-if="notifications.length === 0" class="p-8 text-center">
            <BaseIcon :path="mdiBell" size="48" class="mx-auto text-gray-300 dark:text-gray-600 mb-2" />
            <p class="text-sm text-gray-500 dark:text-gray-400">No tienes notificaciones</p>
          </div>

          <div v-else>
            <div
              v-for="notification in notifications"
              :key="notification.id"
              @click="viewNotification(notification)"
              class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-slate-700 cursor-pointer border-b border-gray-100 dark:border-slate-700 last:border-b-0 transition-colors"
              :class="{ 'bg-blue-50 dark:bg-slate-700/50': !notification.read }"
            >
              <div class="flex items-start gap-3">
                <!-- Indicador de no leída -->
                <div class="flex-shrink-0 mt-1">
                  <div
                    v-if="!notification.read"
                    class="w-2 h-2 bg-blue-500 rounded-full"
                  ></div>
                  <div v-else class="w-2 h-2"></div>
                </div>

                <div class="flex-1 min-w-0">
                  <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                    {{ notification.title }}
                  </p>
                  <p class="text-xs text-gray-600 dark:text-gray-400 line-clamp-2 mt-1">
                    {{ notification.message }}
                  </p>
                  <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                    {{ notification.created_at_formatted?.diff || 'Hace un momento' }}
                  </p>
                </div>

                <!-- Badge de tipo -->
                <div class="flex-shrink-0">
                  <span
                    class="text-xs px-2 py-1 rounded"
                    :class="{
                      'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200': notification.type === 'email',
                      'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': notification.type === 'whatsapp',
                      'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': notification.type === 'system'
                    }"
                  >
                    {{ notification.type === 'email' ? '📧' : notification.type === 'whatsapp' ? '💬' : '⚙️' }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div
          v-if="notifications.length > 0"
          class="px-4 py-3 border-t border-gray-200 dark:border-slate-700"
        >
          <button
            @click="viewAllNotifications"
            class="w-full text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium"
          >
            Ver todas las notificaciones
          </button>
        </div>
      </div>
    </transition>
  </div>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
