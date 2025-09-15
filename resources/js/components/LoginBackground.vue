<script setup lang="ts">
import { onMounted, onBeforeUnmount, ref } from 'vue'

const props = withDefaults(defineProps<{
  /** enable subtle floating particles */
  particles?: boolean
  /** overlay blur/veil strength (0=none, 1=light, 2=strong) */
  veil?: 0 | 1 | 2
}>(), {
  particles: false,
  veil: 1,
})

/* --- optional particles (canvas) --- */
const canvas = ref<HTMLCanvasElement | null>(null)
let rafId: number | null = null
let ctx: CanvasRenderingContext2D | null = null
let w = 0, h = 0, dpr = 1
let pts: {x:number,y:number,vx:number,vy:number,alpha:number,size:number}[] = []

function resize() {
  if (!canvas.value) return
  const el = canvas.value
  dpr = (window.devicePixelRatio || 1)
  w = el.clientWidth
  h = el.clientHeight
  el.width = Math.floor(w * dpr)
  el.height = Math.floor(h * dpr)
  ctx = el.getContext('2d')
}

function initParticles() {
  const count = Math.max(40, Math.floor((w*h)/60000)) // scale with screen
  pts = Array.from({ length: count }, () => ({
    x: Math.random()*w,
    y: Math.random()*h,
    vx: (Math.random()-0.5)*0.15,
    vy: (Math.random()-0.5)*0.15,
    alpha: 0.15 + Math.random()*0.25,
    size: 0.8 + Math.random()*1.6,
  }))
}

function step() {
  if (!ctx) return
  ctx.clearRect(0,0,w*dpr,h*dpr)
  ctx.save()
  ctx.scale(dpr,dpr)
  for (const p of pts) {
    p.x += p.vx; p.y += p.vy
    if (p.x < -10) p.x = w+10
    if (p.x > w+10) p.x = -10
    if (p.y < -10) p.y = h+10
    if (p.y > h+10) p.y = -10
    ctx.globalAlpha = p.alpha
    ctx.beginPath()
    ctx.arc(p.x, p.y, p.size, 0, Math.PI*2)
    ctx.fillStyle = 'rgba(255,255,255,1)'
    ctx.fill()
  }
  ctx.restore()
  rafId = requestAnimationFrame(step)
}

onMounted(() => {
  if (!props.particles || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return
  resize()
  initParticles()
  step()
  window.addEventListener('resize', onResize, { passive: true })
})

function onResize() {
  cancel()
  resize()
  initParticles()
  step()
}

function cancel() {
  if (rafId != null) cancelAnimationFrame(rafId)
  rafId = null
}

onBeforeUnmount(() => {
  cancel()
  window.removeEventListener('resize', onResize)
})
</script>

<template>
  <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
    <!-- Soft gradient mesh base -->
    <div
      class="absolute inset-0 transition-colors duration-500"
      :class="[
        'bg-[radial-gradient(60%_40%_at_20%_20%,rgba(99,102,241,.35),transparent_70%),radial-gradient(35%_35%_at_80%_10%,rgba(236,72,153,.25),transparent_70%),radial-gradient(40%_40%_at_50%_80%,rgba(16,185,129,.25),transparent_70%)]',
        'dark:bg-[radial-gradient(60%_40%_at_20%_20%,rgba(99,102,241,.18),transparent_70%),radial-gradient(35%_35%_at_80%_10%,rgba(236,72,153,.15),transparent_70%),radial-gradient(40%_40%_at_50%_80%,rgba(16,185,129,.15),transparent_70%)]'
      ]"
    />

    <!-- Aurora blobs (animated) -->
    <div class="aurora aurora--one"></div>
    <div class="aurora aurora--two"></div>
    <div class="aurora aurora--three"></div>

    <!-- Optional particles -->
    <canvas v-if="particles" ref="canvas" class="absolute inset-0 w-full h-full"></canvas>

    <!-- Gentle veil to improve text contrast -->
    <div
      v-if="veil>0"
      class="absolute inset-0"
      :class="veil===1 ? 'backdrop-blur-[1px] bg-white/20 dark:bg-black/25' : 'backdrop-blur-[2px] bg-white/30 dark:bg-black/35'"
    />
  </div>
</template>

<style scoped>
/* Animated aurora blobs — pure CSS */
.aurora {
  position: absolute;
  width: 60vmax;
  height: 60vmax;
  filter: blur(60px);
  opacity: .65;
  pointer-events: none;
  mix-blend-mode: screen;
  will-change: transform;
}

.aurora--one {
  left: -10vmax; top: -10vmax;
  background: radial-gradient(closest-side, rgba(99,102,241,.55), transparent 70%);
  animation: float1 18s ease-in-out infinite;
}
.aurora--two {
  right: -15vmax; top: -5vmax;
  background: radial-gradient(closest-side, rgba(236,72,153,.45), transparent 70%);
  animation: float2 22s ease-in-out infinite;
}
.aurora--three {
  left: 10vmax; bottom: -15vmax;
  background: radial-gradient(closest-side, rgba(16,185,129,.45), transparent 70%);
  animation: float3 20s ease-in-out infinite;
}

@keyframes float1 {
  0%,100% { transform: translate3d(0,0,0) rotate(0deg) scale(1); }
  50%     { transform: translate3d(8vmax, 6vmax, 0) rotate(15deg) scale(1.15); }
}
@keyframes float2 {
  0%,100% { transform: translate3d(0,0,0) rotate(0deg) scale(1); }
  50%     { transform: translate3d(-6vmax, 4vmax, 0) rotate(-10deg) scale(1.1); }
}
@keyframes float3 {
  0%,100% { transform: translate3d(0,0,0) rotate(0deg) scale(1); }
  50%     { transform: translate3d(4vmax, -8vmax, 0) rotate(12deg) scale(1.18); }
}

/* Respect reduced motion */
@media (prefers-reduced-motion: reduce) {
  .aurora, .aurora--one, .aurora--two, .aurora--three {
    animation: none !important;
    transform: none !important;
  }
}
</style>
