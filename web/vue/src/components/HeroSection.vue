<script setup>
defineProps({
  hero: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <section id="hero" class="section-wrap relative z-10 pb-16 pt-6 lg:pb-24">
    <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
      <div>
        <span class="section-kicker">{{ hero.eyebrow }}</span>
        <h1 class="mt-6 max-w-3xl font-display text-4xl font-extrabold leading-tight text-white md:text-6xl">
          {{ hero.title }}
        </h1>
        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
          {{ hero.description }}
        </p>

        <div class="mt-8 flex flex-wrap gap-4">
          <a
            :href="hero.primaryCta.url"
            class="rounded-full bg-coral px-7 py-4 font-semibold text-white shadow-lg shadow-coral/30 transition hover:-translate-y-0.5 hover:bg-orange-500"
          >
            {{ hero.primaryCta.label }}
          </a>
          <a
            :href="hero.secondaryCta.url"
            class="rounded-full border border-white/15 px-7 py-4 font-semibold text-white transition hover:border-white/40 hover:bg-white/5"
          >
            {{ hero.secondaryCta.label }}
          </a>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-3">
          <div
            v-for="metric in hero.metrics"
            :key="metric.label"
            class="section-card p-5"
          >
            <p class="text-3xl font-extrabold text-white">{{ metric.value }}</p>
            <p class="mt-2 text-sm text-slate-300">{{ metric.label }}</p>
          </div>
        </div>
      </div>

      <div class="relative">
        <div class="absolute inset-0 rounded-[2rem] bg-gradient-to-br from-coral/30 via-sky/20 to-teal/30 blur-3xl"></div>
        <div class="section-card relative overflow-hidden p-6 shadow-float">
          <div class="rounded-[1.75rem] bg-slate-900/90 p-6">
            <div class="flex items-center justify-between">
              <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Weekly Roadmap</p>
              <span class="rounded-full bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                {{ hero.spotlight.badge }}
              </span>
            </div>

            <h2 class="mt-6 text-2xl font-bold text-white">{{ hero.spotlight.title }}</h2>
            <p class="mt-3 text-slate-300">{{ hero.spotlight.description }}</p>

            <div class="mt-8 space-y-4">
              <div
                v-for="item in hero.spotlight.points"
                :key="item.title"
                class="rounded-2xl border border-white/10 bg-white/5 p-4"
              >
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <p class="font-semibold text-white">{{ item.title }}</p>
                    <p class="mt-1 text-sm text-slate-300">{{ item.description }}</p>
                  </div>
                  <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-slate-200">{{ item.meta }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
