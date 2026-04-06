<script setup>
import AppFooter from './components/AppFooter.vue'
import AppHeader from './components/AppHeader.vue'
import HeroSection from './components/HeroSection.vue'
import AboutSection from './components/AboutSection.vue'
import ServicesSection from './components/ServicesSection.vue'
import NewsSection from './components/NewsSection.vue'
import ContactSection from './components/ContactSection.vue'
import { useLandingContent } from './composables/useLandingContent'
import { appSettings } from './config/settings'

const {
  content,
  loading,
  error,
  submitting,
  submitMessage,
  loadContent,
  sendContactForm,
} = useLandingContent()

async function handleContactSubmit(payload) {
  await sendContactForm(payload)
}
</script>

<template>
  <div class="page-shell min-h-screen pb-8">
    <template v-if="loading">
      <div class="section-wrap flex min-h-screen items-center justify-center">
        <div class="section-card w-full max-w-xl p-10 text-center">
          <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Loading</p>
          <h1 class="mt-4 font-display text-4xl font-bold text-white">Preparing IELTS landing content...</h1>
        </div>
      </div>
    </template>

    <template v-else-if="error">
      <div class="section-wrap flex min-h-screen items-center justify-center">
        <div class="section-card w-full max-w-2xl p-10 text-center">
          <p class="text-sm uppercase tracking-[0.3em] text-rose-300">Content Error</p>
          <h1 class="mt-4 font-display text-4xl font-bold text-white">The page could not be loaded.</h1>
          <p class="mt-4 text-slate-300">{{ error }}</p>
          <button
            class="mt-8 rounded-full bg-white px-6 py-3 font-semibold text-slate-950"
            @click="loadContent"
          >
            Retry
          </button>
        </div>
      </div>
    </template>

    <template v-else-if="content">
      <AppHeader :site-shell="content.siteShell" :main-menu="content.mainMenu" />
      <HeroSection :hero="content.heroBanner" />
      <AboutSection :about="content.aboutUs" />
      <ServicesSection :services="content.services" />
      <NewsSection :news="content.news" />
      <ContactSection
        :contact-form="content.contactForm"
        :submitting="submitting"
        :submit-message="submitMessage"
        @submit="handleContactSubmit"
      />
      <AppFooter :footer="content.footer" />

      <div class="section-wrap mt-6">
        <div class="rounded-3xl border border-white/10 bg-white/5 px-6 py-4 text-sm text-slate-300">
          Current content provider:
          <span class="font-semibold text-white">{{ appSettings.provider }}</span>
          .
          API base:
          <code class="rounded bg-black/20 px-2 py-1">{{ appSettings.drupalBaseUrl || 'same-origin' }}</code>
        </div>
      </div>
    </template>
  </div>
</template>
