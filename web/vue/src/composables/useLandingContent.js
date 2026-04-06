import { onMounted, ref } from 'vue'
import { fetchLandingPageContent, submitContact } from '../services/contentService'

export function useLandingContent() {
  const content = ref(null)
  const loading = ref(true)
  const error = ref('')
  const submitting = ref(false)
  const submitMessage = ref('')

  async function loadContent() {
    loading.value = true
    error.value = ''

    try {
      content.value = await fetchLandingPageContent()
    } catch (err) {
      error.value = err instanceof Error ? err.message : 'Unable to load page content.'
    } finally {
      loading.value = false
    }
  }

  async function sendContactForm(payload) {
    submitting.value = true
    submitMessage.value = ''

    try {
      const response = await submitContact(payload)
      submitMessage.value = response.message || 'Your message has been sent.'
      return response
    } finally {
      submitting.value = false
    }
  }

  onMounted(loadContent)

  return {
    content,
    loading,
    error,
    submitting,
    submitMessage,
    loadContent,
    sendContactForm,
  }
}
