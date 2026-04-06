<script setup>
defineProps({
  services: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <section id="services" class="section-wrap py-10 lg:py-16">
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
      <div>
        <span class="section-kicker">{{ services.eyebrow }}</span>
        <h2 class="mt-5 font-display text-3xl font-bold text-white md:text-4xl">{{ services.title }}</h2>
      </div>
      <p class="max-w-2xl text-slate-300">{{ services.description }}</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-3">
      <article
        v-for="service in services.items"
        :key="service.title"
        class="section-card p-8 transition hover:-translate-y-1 hover:border-coral/30"
      >
        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-coral/15 text-lg font-bold text-coral">
          {{ service.code }}
        </div>
        <h3 class="mt-6 text-2xl font-bold text-white">{{ service.title }}</h3>
        <p class="mt-4 text-slate-300">{{ service.description }}</p>

        <ul class="mt-6 space-y-3">
          <li
            v-for="feature in service.features"
            :key="feature"
            class="rounded-xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200"
          >
            {{ feature }}
          </li>
        </ul>
      </article>
    </div>
  </section>
</template>
