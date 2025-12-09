<template>
  <div class="flex flex-col items-center justify-center py-12">
    <Icon icon="mdi:loading" class="text-5xl text-primary mb-4 animate-spin" />
    <p v-if="message" class="text-gray-600">{{ message }}</p>
  </div>
</template>

<script>
import { Icon } from '@iconify/vue'

export default {
  name: 'LoadingSpinner',
  components: {
    Icon
  },
  props: {
    message: {
      type: String,
      default: 'Carregando...'
    }
  }
}
</script>
