<script setup>
defineProps({
  siteShell: {
    type: Object,
    required: true,
  },
  mainMenu: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <header class="relative z-20">
    <div class="border-b border-white/10 bg-slate-900/70 backdrop-blur">
      <div class="section-wrap flex flex-col gap-4 py-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center gap-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-coral text-sm font-bold text-white shadow-lg shadow-coral/20">
            {{ siteShell.brand.mark }}
          </div>
          <div>
            <p class="font-display text-lg font-bold text-white">{{ siteShell.brand.name }}</p>
            <p class="text-sm text-slate-300">{{ siteShell.brand.tagline }}</p>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 text-sm text-slate-200">
          <span class="rounded-full border border-white/10 px-4 py-2">{{ siteShell.headerBar.schedule }}</span>
          <a class="rounded-full border border-white/10 px-4 py-2 transition hover:border-coral/50 hover:text-white" :href="`mailto:${siteShell.headerBar.email}`">
            {{ siteShell.headerBar.email }}
          </a>
          <a class="rounded-full bg-white px-5 py-2 font-semibold text-slate-950 transition hover:bg-coral hover:text-white" :href="siteShell.headerBar.cta.url">
            {{ siteShell.headerBar.cta.label }}
          </a>
        </div>
      </div>
    </div>

    <div class="section-wrap flex flex-col gap-5 py-6 lg:flex-row lg:items-center lg:justify-between">
      <nav class="flex flex-wrap items-center gap-3 text-sm text-slate-200">
        <a
          v-for="item in mainMenu.items"
          :key="item.label"
          :href="item.url"
          class="rounded-full px-4 py-2 transition hover:bg-white/10 hover:text-white"
        >
          {{ item.label }}
        </a>
      </nav>

      <div class="flex items-center gap-3">
        <div class="rounded-full border border-teal/30 bg-teal/10 px-4 py-2 text-sm text-teal-200">
          {{ siteShell.stats.students }}
        </div>
        <div class="rounded-full border border-gold/30 bg-gold/10 px-4 py-2 text-sm text-gold-100">
          {{ siteShell.stats.score }}
        </div>
      </div>
    </div>
  </header>
</template>
