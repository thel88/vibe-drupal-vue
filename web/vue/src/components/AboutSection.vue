<script setup>
defineProps({
  about: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <section id="about" class="section-wrap py-10 lg:py-16">
    <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
      <div class="section-card overflow-hidden p-8">
        <span class="section-kicker">{{ about.eyebrow }}</span>
        <h2 class="mt-5 font-display text-3xl font-bold text-white md:text-4xl">{{ about.title }}</h2>
        <p class="mt-4 text-lg leading-8 text-slate-300">{{ about.description }}</p>

        <div class="mt-8 grid gap-4 sm:grid-cols-2">
          <div
            v-for="item in about.highlights"
            :key="item.title"
            class="rounded-2xl border border-white/10 bg-slate-900/70 p-5"
          >
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-coral">{{ item.title }}</p>
            <p class="mt-3 text-sm leading-7 text-slate-300">{{ item.description }}</p>
          </div>
        </div>
      </div>

      <div class="grid gap-5">
        <div class="section-card p-8">
          <p class="text-sm uppercase tracking-[0.3em] text-slate-400">Why Learners Stay</p>
          <div class="mt-6 grid gap-4">
            <div
              v-for="point in about.reasons"
              :key="point.label"
              class="flex items-start gap-4 rounded-2xl border border-white/10 bg-white/5 p-4"
            >
              <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 font-bold text-white">
                {{ point.index }}
              </div>
              <div>
                <p class="font-semibold text-white">{{ point.label }}</p>
                <p class="mt-2 text-sm leading-7 text-slate-300">{{ point.text }}</p>
              </div>
            </div>
          </div>
        </div>

        <div class="grid gap-5 md:grid-cols-3">
          <div
            v-for="stat in about.stats"
            :key="stat.label"
            class="section-card p-6"
          >
            <p class="text-3xl font-extrabold text-white">{{ stat.value }}</p>
            <p class="mt-2 text-sm text-slate-300">{{ stat.label }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
