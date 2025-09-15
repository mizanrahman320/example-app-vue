<script setup lang="ts">
import { computed } from 'vue'

type ThemeName = 'ocean' | 'sunset' | 'aurora' | 'neon' | 'emerald' | 'custom'

const THEMES: Record<ThemeName, { c1: string; c2: string; c3: string }> = {
  ocean:   { c1: '#06b6d4', c2: '#3b82f6', c3: '#22d3ee' }, // cyan/blue
  sunset:  { c1: '#ef4444', c2: '#f97316', c3: '#eab308' }, // red/orange/gold
  aurora:  { c1: '#7c3aed', c2: '#06b6d4', c3: '#22c55e' }, // violet/cyan/green
  neon:    { c1: '#a21caf', c2: '#06b6d4', c3: '#22d3ee' }, // magenta/cyan
  emerald: { c1: '#10b981', c2: '#34d399', c3: '#22c55e' }, // greens
  custom:  { c1: '#6366f1', c2: '#ec4899', c3: '#22c55e' }, // will be overridden
}

const props = withDefaults(defineProps<{
  theme?: ThemeName
  /** custom colors (only if theme="custom") */
  primary?: string
  secondary?: string
  accent?: string

  density?: 'coarse' | 'normal' | 'fine'
  speed?: 'slow' | 'normal' | 'fast'
  veil?: 0 | 1 | 2
  forceMotion?: boolean
  waveCount?: number
  waveSizeVmax?: number
}>(), {
  theme: 'aurora',
  density: 'normal',
  speed: 'normal',
  veil: 1,
  forceMotion: false,
  waveCount: 5,
  waveSizeVmax: 28,
})

function hexToRgb(hex: string) {
  const m = hex.replace('#','').match(/^([a-f\d]{3}|[a-f\d]{6})$/i)
  if (!m) return { r: 99, g: 102, b: 241 } // fallback indigo
  let h = m[1]
  if (h.length === 3) h = h.split('').map(x => x + x).join('')
  const num = parseInt(h, 16)
  return { r: (num >> 16) & 255, g: (num >> 8) & 255, b: num & 255 }
}
const rgba = (hex: string, a: number) => {
  const { r, g, b } = hexToRgb(hex); return `rgba(${r}, ${g}, ${b}, ${a})`
}

const vars = computed(() => {
  // palette
  const base = { ...THEMES[props.theme] }
  if (props.theme === 'custom') {
    if (props.primary)   base.c1 = props.primary
    if (props.secondary) base.c2 = props.secondary
    if (props.accent)    base.c3 = props.accent
  }

  // dot grid size
  let size1 = '20px', size2 = '28px'
  if (props.density === 'coarse') { size1 = '26px'; size2 = '36px' }
  if (props.density === 'fine')   { size1 = '14px'; size2 = '20px' }

  // speeds
  let s1 = '36s', s2 = '54s', twinkle = '7s', wave = '6.5s', float = '20s'
  if (props.speed === 'slow')   { s1 = '60s'; s2 = '90s'; twinkle = '10s'; wave = '8s';  float = '28s' }
  if (props.speed === 'fast')   { s1 = '24s'; s2 = '36s'; twinkle = '5s';  wave = '5s';  float = '16s' }

  // colors as rgba
  const dot1Light = rgba(base.c2, 0.16)
  const dot2Light = rgba(base.c1, 0.10)
  const dot1Dark  = rgba('#ffffff', 0.18)
  const dot2Dark  = rgba('#ffffff', 0.12)
  const ringColor = rgba(base.c1, 0.38)
  const ringGlow  = rgba(base.c1, 0.22)

  return {
    '--c1': base.c1,
    '--c2': base.c2,
    '--c3': base.c3,

    '--dots-size-1': size1,
    '--dots-size-2': size2,
    '--dots-speed-1': s1,
    '--dots-speed-2': s2,
    '--dots-twinkle': twinkle,
    '--float-speed': float,

    '--dot1-light': dot1Light,
    '--dot2-light': dot2Light,
    '--dot1-dark':  dot1Dark,
    '--dot2-dark':  dot2Dark,

    '--ring-color': ringColor,
    '--ring-glow':  ringGlow,
    '--wave-speed': wave,
    '--wave-size':  `${props.waveSizeVmax}vmax`,

    '--dots-play':  props.forceMotion ? 'running' : 'initial',
    '--waves-play': props.forceMotion ? 'running' : 'initial',
    '--float-play': props.forceMotion ? 'running' : 'initial',
  } as Record<string,string>
})

const waves = computed(() =>
  Array.from({ length: props.waveCount }, (_, i) => ({
    left: (12 + Math.random()*76).toFixed(1) + '%',
    top:  (18 + Math.random()*64).toFixed(1) + '%',
    delay: (Math.random()*8 + i*0.3).toFixed(2) + 's',
  }))
)
</script>

<template>
  <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" :style="vars" aria-hidden="true">
    <!-- glowing color blobs for depth -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <!-- DOTS (drift + twinkle) -->
    <div class="dots-layer dots-1"></div>
    <div class="dots-layer dots-2"></div>

    <!-- WAVES (expanding rings) -->
    <div v-for="(w, i) in waves" :key="i" class="wave" :style="{ left: w.left, top: w.top, '--delay': w.delay }">
      <span class="ring" style="--i:0"></span>
      <span class="ring" style="--i:1"></span>
      <span class="ring" style="--i:2"></span>
    </div>

    <!-- vignette + veil -->
    <div class="absolute inset-0 bg-[radial-gradient(80%_60%_at_50%_40%,transparent,rgba(0,0,0,.10))] dark:bg-[radial-gradient(80%_60%_at_50%_40%,transparent,rgba(0,0,0,.28))]"></div>
    <div v-if="veil>0" class="absolute inset-0"
         :class="veil===1 ? 'backdrop-blur-[1px] bg-white/18 dark:bg-black/22' : 'backdrop-blur-[2px] bg-white/26 dark:bg-black/32'"/>
  </div>
</template>

<style>
/* --- Glowing orbs (animated) --- */
.orb{
  position:absolute; width:60vmax; height:60vmax; filter: blur(60px);
  border-radius:9999px; opacity:.55; mix-blend-mode:screen; will-change: transform;
  animation: float var(--float-speed,20s) ease-in-out infinite;
  animation-play-state: var(--float-play, running);
}
.orb-1{ left:-12vmax; top:-10vmax; background: radial-gradient(closest-side, var(--c1), transparent 70%); }
.orb-2{ right:-16vmax; top:-6vmax;  background: radial-gradient(closest-side, var(--c2), transparent 70%); animation-direction: reverse; }
.orb-3{ left:8vmax; bottom:-14vmax; background: radial-gradient(closest-side, var(--c3), transparent 70%); }

@keyframes float{
  0%,100%{ transform: translate3d(0,0,0) scale(1) }
  50%    { transform: translate3d(6vmax, -5vmax, 0) scale(1.08) }
}

/* --- Dots (drift + twinkle) --- */
.dots-layer{ position:absolute; inset:0; will-change: background-position,opacity }
.dots-1{
  background-image: radial-gradient(circle at 1px 1px, var(--dot1-light) 1px, transparent 1.6px);
  background-size: var(--dots-size-1) var(--dots-size-1);
  animation: drift1 var(--dots-speed-1,36s) linear infinite, twinkle var(--dots-twinkle,7s) ease-in-out infinite;
  animation-play-state: var(--dots-play, running);
}
.dots-2{
  background-image: radial-gradient(circle at 1px 1px, var(--dot2-light) 1px, transparent 1.6px);
  background-size: var(--dots-size-2) var(--dots-size-2);
  animation: drift2 var(--dots-speed-2,54s) linear infinite reverse, twinkle var(--dots-twinkle,7s) ease-in-out infinite reverse;
  animation-play-state: var(--dots-play, running);
}
.dark .dots-1{ background-image: radial-gradient(circle at 1px 1px, var(--dot1-dark) 1px, transparent 1.6px); }
.dark .dots-2{ background-image: radial-gradient(circle at 1px 1px, var(--dot2-dark) 1px, transparent 1.6px); }

@keyframes drift1{ 0%{background-position:0 0} 50%{background-position:180px 140px} 100%{background-position:360px 0} }
@keyframes drift2{ 0%{background-position:0 0} 50%{background-position:-200px -120px} 100%{background-position:-380px 0} }
@keyframes twinkle{ 0%,100%{opacity:.70; filter:brightness(1)} 50%{opacity:.95; filter:brightness(1.07)} }

/* --- Waves (ripples) --- */
.wave{ position:absolute; width:var(--wave-size,28vmax); height:var(--wave-size,28vmax); transform:translate(-50%,-50%); pointer-events:none; mix-blend-mode:screen }
.ring{
  position:absolute; inset:0; border-radius:9999px; opacity:0; transform:scale(.35);
  border:2px solid var(--ring-color);
  box-shadow: 0 0 24px 4px var(--ring-glow), inset 0 0 1px 1px var(--ring-glow);
  animation: ripple var(--wave-speed,6.5s) linear infinite;
  animation-delay: calc(var(--delay,0s) + var(--i,0)*1.6s);
  animation-play-state: var(--waves-play, running);
}
@keyframes ripple{ 0%{opacity:.5; transform:scale(.35)} 70%{opacity:.12; transform:scale(1.15)} 100%{opacity:0; transform:scale(1.25)} }

/* Reduced motion */
@media (prefers-reduced-motion: reduce){
  .orb,.dots-1,.dots-2,.ring{ animation: none !important; }
}
</style>
