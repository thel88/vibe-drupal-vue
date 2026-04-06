<script setup>
import { reactive } from 'vue'

const props = defineProps({
  contactForm: {
    type: Object,
    required: true,
  },
  submitting: {
    type: Boolean,
    default: false,
  },
  submitMessage: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['submit'])

const form = reactive({
  name: '',
  email: '',
  phone: '',
  goal: '',
  message: '',
})

function handleSubmit() {
  emit('submit', {
    ...form,
    formId: props.contactForm.formId,
  })

  form.name = ''
  form.email = ''
  form.phone = ''
  form.goal = ''
  form.message = ''
}
</script>

<template>
  <section id="contact" class="section-wrap py-10 lg:py-16">
    <div class="grid gap-6 lg:grid-cols-[0.88fr_1.12fr]">
      <div class="section-card p-8">
        <span class="section-kicker">{{ contactForm.eyebrow }}</span>
        <h2 class="mt-5 font-display text-3xl font-bold text-white md:text-4xl">{{ contactForm.title }}</h2>
        <p class="mt-4 text-lg leading-8 text-slate-300">{{ contactForm.description }}</p>

        <div class="mt-8 space-y-4">
          <div
            v-for="item in contactForm.details"
            :key="item.label"
            class="rounded-2xl border border-white/10 bg-white/5 p-4"
          >
            <p class="text-sm uppercase tracking-[0.18em] text-slate-400">{{ item.label }}</p>
            <p class="mt-2 text-lg font-semibold text-white">{{ item.value }}</p>
          </div>
        </div>
      </div>

      <div class="section-card p-8">
        <form class="grid gap-5" @submit.prevent="handleSubmit">
          <div class="grid gap-5 md:grid-cols-2">
            <label class="grid gap-2">
              <span class="text-sm text-slate-300">Full name</span>
              <input
                v-model="form.name"
                type="text"
                required
                class="rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-4 text-white outline-none transition focus:border-coral/60"
              />
            </label>

            <label class="grid gap-2">
              <span class="text-sm text-slate-300">Email</span>
              <input
                v-model="form.email"
                type="email"
                required
                class="rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-4 text-white outline-none transition focus:border-coral/60"
              />
            </label>
          </div>

          <div class="grid gap-5 md:grid-cols-2">
            <label class="grid gap-2">
              <span class="text-sm text-slate-300">Phone</span>
              <input
                v-model="form.phone"
                type="tel"
                class="rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-4 text-white outline-none transition focus:border-coral/60"
              />
            </label>

            <label class="grid gap-2">
              <span class="text-sm text-slate-300">Target score</span>
              <select
                v-model="form.goal"
                class="rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-4 text-white outline-none transition focus:border-coral/60"
              >
                <option value="" disabled>Select target</option>
                <option v-for="goal in contactForm.goals" :key="goal" :value="goal">{{ goal }}</option>
              </select>
            </label>
          </div>

          <label class="grid gap-2">
            <span class="text-sm text-slate-300">Message</span>
            <textarea
              v-model="form.message"
              rows="5"
              class="rounded-2xl border border-white/10 bg-slate-900/80 px-4 py-4 text-white outline-none transition focus:border-coral/60"
            />
          </label>

          <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <button
              type="submit"
              :disabled="submitting"
              class="rounded-full bg-white px-7 py-4 font-semibold text-slate-950 transition hover:bg-coral hover:text-white disabled:cursor-not-allowed disabled:opacity-70"
            >
              {{ submitting ? 'Sending...' : contactForm.submitLabel }}
            </button>

            <p class="text-sm text-emerald-300" v-if="submitMessage">{{ submitMessage }}</p>
          </div>
        </form>
      </div>
    </div>
  </section>
</template>
