<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import LayoutMain from '@/Layouts/LayoutMain.vue';
import FormField from "@/Components/FormField.vue";
import FormControl from "@/Components/FormControl.vue";
import BaseDivider from "@/Components/BaseDivider.vue";
import BaseButton from "@/Components/BaseButton.vue";
import BaseButtons from "@/Components/BaseButtons.vue";
import SectionTitleLineWithButton from "@/Components/SectionTitleLineWithButton.vue";
import CardBox from "@/Components/CardBox.vue";
import NotificationBar from "@/Components/NotificationBar.vue";
import FormControlCheckbox from "@/Components/FormControlCheckbox.vue";
import UserSearchSelect from '@/Components/UserSearchSelect.vue';
import {
  mdiBellAlert,
  mdiText,
  mdiTextBox,
  mdiCheckboxMarked,
  mdiArrowLeft,
  mdiOfficeBuilding,
} from "@mdi/js";

const props = defineProps({
  notification: Object,
  titulo: String,
  routeName: String,
  gyms: Array,
});

const form = useForm({
  gym_id: props.notification.gym_id,
  user_id: props.notification.user_id,
  title: props.notification.title,
  message: props.notification.message,
  type: props.notification.type,
  read: props.notification.read,
});

const selectedUser = ref({
  id: props.notification.user?.id,
  name: props.notification.user?.name,
  last_name: props.notification.user?.last_name,
  mother_last_name: props.notification.user?.mother_last_name,
  email: props.notification.user?.email,
});

// Cuando cambia el gimnasio, resetear el usuario
watch(() => form.gym_id, (newGymId, oldGymId) => {
  if (newGymId !== oldGymId && oldGymId !== undefined) {
    form.user_id = '';
    selectedUser.value = null;
  }
});

const onUserSelected = (user) => {
  selectedUser.value = {
    id: user.id,
    name: user.name,
    last_name: user.last_name,
    mother_last_name: user.mother_last_name,
    email: user.email
  };
  form.user_id = user.id;
};

const submit = () => {
  form.patch(route(`${props.routeName}update`, props.notification.id))
};
</script>

<template>
  <LayoutMain :title="titulo">
    <SectionTitleLineWithButton :title="titulo" main :icon="mdiBellAlert" />

    <NotificationBar v-if="$page.props.flash.message" color="success" :icon="mdiCheckboxMarked" :outline="false">
      {{ $page.props.flash.message }}
    </NotificationBar>

    <CardBox form @submit.prevent="submit">
      <!-- Paso 1: Selección de Gimnasio -->
      <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
          <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm">1</span>
          Seleccionar Gimnasio
        </h3>
        <FormField :error="form.errors.gym_id" label="Gimnasio" required help="Selecciona el gimnasio">
          <FormControl v-model="form.gym_id" type="select" required :icon="mdiOfficeBuilding" :options="gyms"
            value-select="id" placeholder="Seleccione un gimnasio" />
        </FormField>
      </div>

      <BaseDivider />

      <!-- Paso 2: Selección de Usuario -->
      <div v-if="form.gym_id" class="mb-6 animate-fade-in">
        <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
          <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm">2</span>
          Seleccionar Usuario
        </h3>
        <FormField :error="form.errors.user_id" label="Usuario" required help="Busca y selecciona el usuario">
          <UserSearchSelect v-model="form.user_id" :gym-id="form.gym_id" @user-selected="onUserSelected" />
        </FormField>

        <!-- Información del usuario seleccionado -->
        <div v-if="selectedUser" class="mt-3 p-4 bg-blue-50 border border-blue-200 rounded-lg">
          <p class="text-sm font-medium text-blue-900">Usuario seleccionado:</p>
          <p class="text-base font-semibold text-blue-800">
            {{ selectedUser.name }} {{ selectedUser.last_name }} {{ selectedUser.mother_last_name }}
          </p>
          <p class="text-sm text-blue-600">{{ selectedUser.email }}</p>
        </div>
      </div>

      <BaseDivider v-if="form.gym_id" />

      <!-- Paso 3: Detalles de la Notificación -->
      <div v-if="form.gym_id && form.user_id" class="mb-6 animate-fade-in">
        <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
          <span class="bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm">3</span>
          Detalles de la Notificación
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
          <FormField :error="form.errors.title" label="Título" required>
            <FormControl v-model="form.title" type="text" placeholder="Ingresa el título de la notificación"
              :icon="mdiText" />
          </FormField>

          <FormField :error="form.errors.type" label="Tipo de Notificación" required>
            <select v-model="form.type"
              class="px-3 py-2 max-w-full focus:ring focus:outline-none border-gray-700 rounded w-full dark:placeholder-gray-400 bg-white dark:bg-slate-700 border dark:border-slate-200"
              :class="form.errors.type ? 'border-red-500' : ''">
              <option value="email">📧 Email</option>
              <option value="whatsapp">💬 WhatsApp (Próximamente)</option>
              <option value="system">⚙️ Sistema</option>
            </select>
          </FormField>
        </div>

        <FormField :error="form.errors.message" label="Mensaje" required>
          <textarea v-model="form.message" rows="5" placeholder="Ingresa el mensaje de la notificación..."
            class="px-3 py-2 max-w-full focus:ring focus:outline-none border-gray-700 rounded w-full dark:placeholder-gray-400 bg-white dark:bg-slate-700 border dark:border-slate-200"
            :class="form.errors.message ? 'border-red-500' : ''" />
        </FormField>

        <BaseDivider />

        <FormField label="Estado">
          <FormControlCheckbox v-model="form.read" label="Marcar como leída" />
        </FormField>
      </div>

      <BaseDivider v-if="form.gym_id && form.user_id" />

      <!-- Botones de Acción -->
      <BaseButtons>
        <BaseButton @click="submit" type="submit" color="info" label="Actualizar Notificación" :icon="mdiCheckboxMarked"
          :disabled="!form.gym_id || !form.user_id || !form.title || !form.message" outline />
        <BaseButton :href="route(`${props.routeName}index`)" type="reset" color="danger" outline label="Cancelar" />
      </BaseButtons>
    </CardBox>
  </LayoutMain>
</template>

<style scoped>
@keyframes fade-in {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fade-in 0.3s ease-out;
}
</style>
