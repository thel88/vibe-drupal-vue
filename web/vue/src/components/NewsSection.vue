<script setup>
defineProps({
  news: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <section id="news" class="section-wrap py-10 lg:py-16">
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
      <div>
        <span class="section-kicker">{{ news.eyebrow }}</span>
        <h2 class="mt-5 font-display text-3xl font-bold text-white md:text-4xl">{{ news.title }}</h2>
      </div>
      <a
        :href="news.cta.url"
        class="inline-flex rounded-full border border-white/15 px-5 py-3 font-semibold text-white transition hover:border-white/40 hover:bg-white/5"
      >
        {{ news.cta.label }}
      </a>
    </div>

    <div class="grid gap-5 lg:grid-cols-3">
      <article
        v-for="item in news.items"
        :key="item.title"
        class="section-card overflow-hidden"
      >
        <div class="h-44 bg-gradient-to-br" :style="{ background: item.background }"></div>
        <div class="p-7">
          <div class="flex items-center gap-3 text-xs uppercase tracking-[0.18em] text-slate-400">
            <span>{{ item.category }}</span>
            <span>{{ item.date }}</span>
          </div>
          <h3 class="mt-4 text-2xl font-bold text-white">{{ item.title }}</h3>
          <p class="mt-4 text-slate-300">{{ item.excerpt }}</p>
          <a
            :href="item.url"
            class="mt-6 inline-flex text-sm font-semibold text-coral transition hover:text-orange-400"
          >
            Read article
          </a>
        </div>
      </article>
    </div>
  </section>
</template>
