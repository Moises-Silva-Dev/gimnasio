<script setup>
import Swal from "sweetalert2";
import Pagination from '@/Shared/Pagination.vue';
import { router } from '@inertiajs/vue3'
import LayoutMain from '@/Layouts/LayoutMain.vue';
import { mdiBellAlert, mdiDeleteOutline, mdiInformation, mdiPlus, mdiPencil, mdiEye } from "@mdi/js";
import CardBox from "@/Components/CardBox.vue";
import SectionTitleLineWithButton from "@/Components/SectionTitleLineWithButton.vue";
import BaseButtons from "@/Components/BaseButtons.vue";
import BaseButton from "@/Components/BaseButton.vue";
import CardBoxComponentEmpty from "@/Components/CardBoxComponentEmpty.vue";
import NotificationBar from "@/Components/NotificationBar.vue";
import SearchBar from '@/Components/SearchBar.vue'
import { ref } from 'vue'

const props = defineProps({
    notifications: Object,
    titulo: String,
    routeName: String,
    filters: Object,
})

const filters = ref({
    search: props.filters?.search ?? '',
})

const getTypeColor = (type) => {
    const colors = {
        'email': 'info',
        'whatsapp': 'success',
        'system': 'warning',
    };
    return colors[type] || 'info';
};

const getTypeBadge = (type) => {
    const badges = {
        'email': '📧 Email',
        'whatsapp': '💬 WhatsApp',
        'system': '⚙️ Sistema',
    };
    return badges[type] || type;
};

const eliminarNotificacion = (id) => {
    Swal.fire({
        title: "¿Está seguro?",
        text: "Esta acción no se puede revertir",
        icon: "warning",
        showCancelButton: true,
        cancelButtonColor: "#d33",
        confirmButtonColor: "#3085d6",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
    }).then((res) => {
        if (res.isConfirmed) {
            router.delete(route(`${props.routeName}destroy`, id))
        }
    });
};

const marcarComoLeida = (notification) => {
    router.patch(route(`${props.routeName}update`, notification.id), {
        gym_id: notification.gym_id,
        user_id: notification.user_id,
        title: notification.title,
        message: notification.message,
        type: notification.type,
        read: !notification.read,
    });
};
</script>

<template>
    <LayoutMain>
        <SectionTitleLineWithButton :title="titulo" main :icon="mdiBellAlert">
            <BaseButton :href="route(`${props.routeName}create`)" color="warning" label="Crear" :icon="mdiPlus" />
        </SectionTitleLineWithButton>

        <SearchBar v-model="filters.search" :routeName="routeName" placeholder="Buscar notificaciones..." />

        <NotificationBar v-if="$page.props.flash.success" color="success" :icon="mdiInformation" :outline="false">
            {{ $page.props.flash.success }}
        </NotificationBar>

        <NotificationBar v-if="$page.props.flash.error" color="danger" :icon="mdiInformation" :outline="false">
            {{ $page.props.flash.error }}
        </NotificationBar>

        <CardBox v-if="notifications.data.length < 1">
            <CardBoxComponentEmpty />
        </CardBox>

        <CardBox v-else class="mb-6" has-table>
            <table>
                <thead>
                    <tr>
                        <th />
                        <th>Gimnasio</th>
                        <th>Usuario</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Fecha Creación</th>
                        <th></th>
                        <th />
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="notification in notifications.data" :key="notification.id">
                        <td class="border-b-0 lg:w-6 before:hidden">
                            <div
                                v-if="notification.read"
                                class="inline-flex justify-center items-center w-6 h-6 text-gray-500"
                            >
                                ✓
                            </div>
                            <div v-else class="inline-flex justify-center items-center w-6 h-6 text-yellow-500">
                                ●
                            </div>
                        </td>
                        <td data-label="Gimnasio">
                            {{ notification.gym?.name || 'N/A' }}
                        </td>
                        <td data-label="Usuario">
                            {{ notification.user?.name || 'N/A' }}
                        </td>
                        <td data-label="Título">
                            <strong>{{ notification.title }}</strong>
                        </td>
                        <td data-label="Tipo">
                            <span :class="`px-2 py-1 rounded text-white text-sm bg-${getTypeColor(notification.type)}-500`">
                                {{ getTypeBadge(notification.type) }}
                            </span>
                        </td>
                        <td data-label="Estado">
                            <span v-if="notification.read" class="text-green-600 font-semibold">Leída</span>
                            <span v-else class="text-yellow-600 font-semibold">No leída</span>
                        </td>
                        <td data-label="Fecha Creación">
                            {{ new Date(notification.created_at).toLocaleDateString('es-ES') }}
                        </td>
                        <td class="before:hidden space-x-2">
                            <BaseButtons type="justify-start lg:justify-end" no-wrap>
                                <BaseButton
                                    color="success"
                                    :icon="mdiEye"
                                    small
                                    :href="route(`${props.routeName}show`, notification.id)"
                                />
                                <BaseButton
                                    color="warning"
                                    :icon="mdiPencil"
                                    small
                                    :href="route(`${props.routeName}edit`, notification.id)"
                                />
                                <BaseButton
                                    color="danger"
                                    :icon="mdiDeleteOutline"
                                    small
                                    @click="eliminarNotificacion(notification.id)"
                                />
                            </BaseButtons>
                        </td>
                    </tr>
                </tbody>
            </table>
        </CardBox>

        <div v-if="notifications.data.length > 0" class="mt-6">
            <Pagination :links="notifications.links" />
        </div>
    </LayoutMain>
</template>
