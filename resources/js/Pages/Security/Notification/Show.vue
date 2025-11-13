<script setup>
import { router } from '@inertiajs/vue3';
import LayoutMain from '@/Layouts/LayoutMain.vue';
import CardBox from "@/Components/CardBox.vue";
import SectionTitleLineWithButton from "@/Components/SectionTitleLineWithButton.vue";
import BaseButton from "@/Components/BaseButton.vue";
import BaseButtons from "@/Components/BaseButtons.vue";
import BaseDivider from "@/Components/BaseDivider.vue";
import {
  mdiBellAlert,
  mdiPencil,
  mdiDeleteOutline,
  mdiArrowLeft,
} from "@mdi/js";
import Swal from "sweetalert2";

const props = defineProps({
  notification: Object,
  titulo: String,
});

const getTypeIcon = (type) => {
  const icons = {
    'email': '📧',
    'whatsapp': '💬',
    'system': '⚙️',
  };
  return icons[type] || '📬';
};

const getTypeLabel = (type) => {
  const labels = {
    'email': 'Email',
    'whatsapp': 'WhatsApp',
    'system': 'Sistema',
  };
  return labels[type] || type;
};

const getTypeColor = (type) => {
  const colors = {
    'email': 'blue',
    'whatsapp': 'green',
    'system': 'yellow',
  };
  return colors[type] || 'gray';
};



const formatDate = (date) => {
  return new Date(date).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};
</script>

<template>
  <LayoutMain :title="titulo">
    <SectionTitleLineWithButton :title="titulo" main :icon="mdiBellAlert" />

    <CardBox class="mb-6">
      <!-- Encabezado con estado -->
      <div class="flex justify-between items-start mb-6">
        <div>
          <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ notification.title }}
          </h2>
          <div class="mt-2 flex items-center gap-2">
            <span :class="`text-2xl`">{{ getTypeIcon(notification.type) }}</span>
            <span :class="`px-3 py-1 rounded text-white text-sm bg-${getTypeColor(notification.type)}-500`">
              {{ getTypeLabel(notification.type) }}
            </span>
            <span v-if="notification.read" class="px-3 py-1 rounded text-white text-sm bg-green-500">
              ✓ Leída
            </span>
            <span v-else class="px-3 py-1 rounded text-white text-sm bg-yellow-500">
              ○ No leída
            </span>
          </div>
        </div>
      </div>

      <BaseDivider />

      <!-- Información del Gimnasio y Usuario -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Gimnasio</p>
          <p class="text-lg font-semibold text-gray-800 dark:text-white">
            {{ notification.gym?.name || 'N/A' }}
          </p>
        </div>
        <div>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Usuario</p>
          <p class="text-lg font-semibold text-gray-800 dark:text-white">
            {{ notification.user?.name }} {{ notification.user?.last_name || '' }}
          </p>
        </div>
      </div>

      <BaseDivider />

      <!-- Mensaje -->
      <div class="mb-6">
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Mensaje</p>
        <div class="p-4 bg-gray-100 dark:bg-gray-800 rounded-lg border border-gray-300 dark:border-gray-600">
          <p class="text-gray-800 dark:text-white whitespace-pre-wrap">
            {{ notification.message }}
          </p>
        </div>
      </div>

      <BaseDivider />

      <!-- Fechas -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Fecha de Creación</p>
          <p class="text-gray-800 dark:text-white">
            {{ formatDate(notification.created_at) }}
          </p>
        </div>
        <div>
          <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Última Actualización</p>
          <p class="text-gray-800 dark:text-white">
            {{ formatDate(notification.updated_at) }}
          </p>
        </div>
      </div>

      <BaseDivider />

      <!-- Botones de Acción -->
      <BaseButtons>
        <BaseButton
          color="warning"
          label="Editar"
          outline
          :icon="mdiPencil"
          :href="route('notifications.edit', notification.id)"
          
        />
     
        <BaseButton
          color="danger"
          outline
          label="Volver"
          :icon="mdiArrowLeft"
          :href="route('notifications.index')"
        />
      </BaseButtons>
    </CardBox>
  </LayoutMain>
</template>
