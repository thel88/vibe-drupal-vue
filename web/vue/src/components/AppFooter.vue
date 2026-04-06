<script setup>
defineProps({
  footer: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <footer id="footer" class="section-wrap py-10 lg:py-16">
    <div class="section-card overflow-hidden p-8">
      <div class="grid gap-8 lg:grid-cols-[1fr_0.8fr_0.8fr_0.8fr]">
        <div>
          <p class="font-display text-2xl font-bold text-white">{{ footer.brand.name }}</p>
          <p class="mt-4 max-w-sm text-slate-300">{{ footer.brand.description }}</p>
        </div>

        <div>
          <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">Quick Links</p>
          <div class="mt-4 grid gap-3 text-slate-200">
            <a v-for="link in footer.quickLinks" :key="link.label" :href="link.url">{{ link.label }}</a>
          </div>
        </div>

        <div>
          <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">Programs</p>
          <div class="mt-4 grid gap-3 text-slate-200">
            <a v-for="link in footer.programLinks" :key="link.label" :href="link.url">{{ link.label }}</a>
          </div>
        </div>

        <div>
          <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">Contact</p>
          <div class="mt-4 grid gap-3 text-slate-200">
            <p>{{ footer.contact.address }}</p>
            <a :href="`tel:${footer.contact.phone}`">{{ footer.contact.phone }}</a>
            <a :href="`mailto:${footer.contact.email}`">{{ footer.contact.email }}</a>
          </div>
        </div>
      </div>

      <div class="mt-8 border-t border-white/10 pt-6 text-sm text-slate-400">
        {{ footer.copyright }}
      </div>
    </div>
  </footer>
</template>
