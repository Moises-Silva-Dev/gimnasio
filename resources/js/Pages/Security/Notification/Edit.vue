<script setup>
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
import {
  mdiBellAlert,
  mdiText,
  mdiTextBox,
  mdiCheckboxMarked,
  mdiArrowLeft,
} from "@mdi/js";

const props = defineProps({
  notification: Object,
  titulo: String,
  routeName: String,
  gyms: Array,
  users: Array,
});

const form = useForm({
  gym_id: props.notification.gym_id,
  user_id: props.notification.user_id,
  title: props.notification.title,
  message: props.notification.message,
  type: props.notification.type,
  read: props.notification.read,
});

const submit = () => {
  form.patch(route(`${props.routeName}update`, props.notification.id))
};
</script>

<template>
  <LayoutMain :title="titulo">
    <SectionTitleLineWithButton :title="titulo" main :icon="mdiBellAlert" />

    <NotificationBar 
      v-if="$page.props.flash.message" 
      color="success" 
      :icon="mdiCheckboxMarked" 
      :outline="false"
    >
      {{ $page.props.flash.message }}
    </NotificationBar>

    <CardBox form @submit.prevent="submit">
      <!-- Información General en Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <FormField :error="form.errors.gym_id" label="Gimnasio" required>
          <select
            v-model="form.gym_id"
            class="px-3 py-2 max-w-full focus:ring focus:outline-none border-gray-700 rounded w-full dark:placeholder-gray-400 bg-white dark:bg-slate-700 border dark:border-slate-200"
            :class="form.errors.gym_id ? 'border-red-500' : ''"
          >
            <option value="">Selecciona un gimnasio</option>
            <option v-for="gym in gyms" :key="gym.id" :value="gym.id">
              {{ gym.name }}
            </option>
          </select>
        </FormField>

        <FormField :error="form.errors.user_id" label="Usuario" required>
          <select
            v-model="form.user_id"
            class="px-3 py-2 max-w-full focus:ring focus:outline-none border-gray-700 rounded w-full dark:placeholder-gray-400 bg-white dark:bg-slate-700 border dark:border-slate-200"
            :class="form.errors.user_id ? 'border-red-500' : ''"
          >
            <option value="">Selecciona un usuario</option>
            <option v-for="user in users" :key="user.id" :value="user.id">
              {{ user.name }} {{ user.last_name }}
            </option>
          </select>
        </FormField>
      </div>

      <BaseDivider />

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <FormField :error="form.errors.title" label="Título" required>
          <FormControl 
            v-model="form.title" 
            type="text" 
            placeholder="Ingresa el título de la notificación"
            :icon="mdiText" 
          />
        </FormField>

        <FormField :error="form.errors.type" label="Tipo de Notificación" required>
          <select
            v-model="form.type"
            class="px-3 py-2 max-w-full focus:ring focus:outline-none border-gray-700 rounded w-full dark:placeholder-gray-400 bg-white dark:bg-slate-700 border dark:border-slate-200"
            :class="form.errors.type ? 'border-red-500' : ''"
          >
            <option value="email">📧 Email</option>
            <option value="whatsapp">💬 WhatsApp</option>
            <option value="system">⚙️ Sistema</option>
          </select>
        </FormField>
      </div>

      <BaseDivider />

      <FormField :error="form.errors.message" label="Mensaje" required>
        <textarea
          v-model="form.message"
          rows="5"
          placeholder="Ingresa el mensaje de la notificación..."
          class="px-3 py-2 max-w-full focus:ring focus:outline-none border-gray-700 rounded w-full dark:placeholder-gray-400 bg-white dark:bg-slate-700 border dark:border-slate-200"
          :class="form.errors.message ? 'border-red-500' : ''"
        />
      </FormField>

      <BaseDivider />

      <FormField label="Estado">
        <FormControlCheckbox 
          v-model="form.read" 
          label="Marcar como leída"
        />
      </FormField>

      <BaseDivider />

      <!-- Botones de Acción -->
      <BaseButtons>
        <BaseButton
          type="submit"
          color="info"
          label="Actualizar Notificación"
          :icon="mdiCheckboxMarked"
          outline
        />
     <BaseButton :href="route(`${props.routeName}index`)" type="reset" color="danger" outline
                        label="Cancelar" />
      </BaseButtons>
    </CardBox>
  </LayoutMain>
</template>
