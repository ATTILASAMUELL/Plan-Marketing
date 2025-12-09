<template>
  <span :class="badgeClasses">
    {{ text }}
  </span>
</template>

<script>
export default {
  name: 'StatusBadge',
  props: {
    status: {
      type: String,
      required: true,
      validator: (value) => ['success', 'error', 'loading', 'warning'].includes(value)
    },
    text: {
      type: String,
      required: true
    }
  },
  computed: {
    badgeClasses() {
      const baseClasses = 'inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold'
      const statusClasses = {
        success: 'bg-green-100 text-green-800',
        error: 'bg-red-100 text-red-800',
        loading: 'bg-yellow-100 text-yellow-800',
        warning: 'bg-orange-100 text-orange-800'
      }
      return `${baseClasses} ${statusClasses[this.status]}`
    }
  }
}
</script>
