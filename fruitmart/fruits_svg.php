<?php
// fruits_svg.php — Rich, botanically-detailed SVG fruit illustrations
// Each SVG uses layered gradients, highlights, shadows & leaf detail

function getFruitSVG(string $name, int $size = 120): string {
    $n = strtolower($name);
    $uid = substr(md5($name . $size . rand(1,9999)), 0, 6); // unique gradient IDs

    // ── MANGO ──────────────────────────────────────────────────────────────
    if (str_contains($n, 'mango')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="mg_{$uid}" cx="38%" cy="32%" r="65%">
      <stop offset="0%"   stop-color="#fef08a"/>
      <stop offset="45%"  stop-color="#fb923c"/>
      <stop offset="100%" stop-color="#c2410c"/>
    </radialGradient>
    <radialGradient id="mgs_{$uid}" cx="25%" cy="25%" r="45%">
      <stop offset="0%"   stop-color="#fefce8" stop-opacity=".7"/>
      <stop offset="100%" stop-color="#fefce8" stop-opacity="0"/>
    </radialGradient>
    <radialGradient id="mgd_{$uid}" cx="70%" cy="75%" r="40%">
      <stop offset="0%"   stop-color="#9a3412" stop-opacity=".35"/>
      <stop offset="100%" stop-color="#9a3412" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <!-- shadow -->
  <ellipse cx="62" cy="108" rx="30" ry="6" fill="#1c1917" fill-opacity=".1"/>
  <!-- body -->
  <ellipse cx="60" cy="68" rx="38" ry="42" fill="url(#mg_{$uid})"/>
  <!-- depth shading -->
  <ellipse cx="60" cy="68" rx="38" ry="42" fill="url(#mgd_{$uid})"/>
  <!-- highlight -->
  <ellipse cx="60" cy="68" rx="38" ry="42" fill="url(#mgs_{$uid})"/>
  <ellipse cx="44" cy="48" rx="12" ry="8" fill="#fefce8" fill-opacity=".5" transform="rotate(-25 44 48)"/>
  <!-- beak tip -->
  <ellipse cx="60" cy="108" rx="6" ry="4" fill="#9a3412" fill-opacity=".5"/>
  <!-- stem -->
  <path d="M60 27 Q63 14 72 10 Q78 8 80 6" stroke="#365314" stroke-width="2.5" fill="none" stroke-linecap="round"/>
  <!-- leaf -->
  <path d="M68 12 Q82 4 88 10 Q80 18 68 12Z" fill="#4ade80"/>
  <path d="M68 12 Q76 8 84 10 Q78 16 68 12Z" fill="#22c55e"/>
  <line x1="68" y1="12" x2="84" y2="10" stroke="#15803d" stroke-width=".8" opacity=".6"/>
  <line x1="70" y1="13" x2="80" y2="7"  stroke="#15803d" stroke-width=".5" opacity=".4"/>
</svg>
SVG;

    // ── WATERMELON ─────────────────────────────────────────────────────────
    if (str_contains($n, 'watermelon')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="wf_{$uid}" cx="42%" cy="38%" r="60%">
      <stop offset="0%"   stop-color="#fca5a5"/>
      <stop offset="55%"  stop-color="#ef4444"/>
      <stop offset="100%" stop-color="#991b1b"/>
    </radialGradient>
    <radialGradient id="ws_{$uid}" cx="25%" cy="25%" r="40%">
      <stop offset="0%"   stop-color="#fecaca" stop-opacity=".6"/>
      <stop offset="100%" stop-color="#fecaca" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="34" ry="5" fill="#1c1917" fill-opacity=".08"/>
  <!-- rind layers -->
  <ellipse cx="60" cy="70" rx="50" ry="40" fill="#15803d"/>
  <ellipse cx="60" cy="70" rx="47" ry="37" fill="#4ade80"/>
  <ellipse cx="60" cy="70" rx="44" ry="34" fill="#86efac"/>
  <!-- white rind -->
  <ellipse cx="60" cy="70" rx="41" ry="31" fill="#f0fdf4"/>
  <!-- flesh -->
  <ellipse cx="60" cy="71" rx="38" ry="28" fill="url(#wf_{$uid})"/>
  <ellipse cx="60" cy="71" rx="38" ry="28" fill="url(#ws_{$uid})"/>
  <!-- seeds -->
  <ellipse cx="44" cy="68" rx="3"   ry="4.5" fill="#1c1917" opacity=".8" transform="rotate(-15 44 68)"/>
  <ellipse cx="57" cy="63" rx="3"   ry="4.5" fill="#1c1917" opacity=".8" transform="rotate( 5  57 63)"/>
  <ellipse cx="71" cy="67" rx="3"   ry="4.5" fill="#1c1917" opacity=".8" transform="rotate( 18 71 67)"/>
  <ellipse cx="50" cy="79" rx="2.5" ry="4"   fill="#1c1917" opacity=".7" transform="rotate(-8  50 79)"/>
  <ellipse cx="67" cy="77" rx="2.5" ry="4"   fill="#1c1917" opacity=".7" transform="rotate( 12 67 77)"/>
  <!-- highlight -->
  <ellipse cx="38" cy="60" rx="9" ry="6" fill="#fecaca" fill-opacity=".45" transform="rotate(-20 38 60)"/>
</svg>
SVG;

    // ── STRAWBERRY ──────────────────────────────────────────────────────────
    if (str_contains($n, 'strawberry')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="sb_{$uid}" cx="36%" cy="30%" r="65%">
      <stop offset="0%"   stop-color="#fca5a5"/>
      <stop offset="50%"  stop-color="#ef4444"/>
      <stop offset="100%" stop-color="#991b1b"/>
    </radialGradient>
    <radialGradient id="sbs_{$uid}" cx="28%" cy="28%" r="45%">
      <stop offset="0%"   stop-color="#fef2f2" stop-opacity=".65"/>
      <stop offset="100%" stop-color="#fef2f2" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="24" ry="5" fill="#1c1917" fill-opacity=".1"/>
  <!-- leaves / sepals -->
  <path d="M47 38 Q40 20 50 15 Q55 25 58 32Z" fill="#4ade80"/>
  <path d="M58 34 Q56 15 62 12 Q66 22 65 32Z" fill="#22c55e"/>
  <path d="M65 34 Q72 17 78 20 Q74 30 67 36Z" fill="#4ade80"/>
  <path d="M44 40 Q34 24 38 18 Q44 28 48 38Z" fill="#86efac"/>
  <path d="M71 38 Q82 24 80 18 Q74 28 70 38Z" fill="#86efac"/>
  <!-- calyx base -->
  <ellipse cx="60" cy="36" rx="14" ry="6" fill="#15803d"/>
  <!-- body -->
  <path d="M34 47 Q28 68 34 82 Q42 98 60 104 Q78 98 86 82 Q92 68 86 47 Q75 32 60 36 Q45 32 34 47Z" fill="url(#sb_{$uid})"/>
  <path d="M34 47 Q28 68 34 82 Q42 98 60 104 Q78 98 86 82 Q92 68 86 47 Q75 32 60 36 Q45 32 34 47Z" fill="url(#sbs_{$uid})"/>
  <!-- seeds (achenes) -->
  <ellipse cx="48" cy="55" rx="2.5" ry="3.5" fill="#fef2f2" opacity=".9" transform="rotate(-12 48 55)"/>
  <ellipse cx="62" cy="50" rx="2.5" ry="3.5" fill="#fef2f2" opacity=".9" transform="rotate(  4 62 50)"/>
  <ellipse cx="74" cy="58" rx="2.5" ry="3.5" fill="#fef2f2" opacity=".9" transform="rotate( 16 74 58)"/>
  <ellipse cx="45" cy="68" rx="2.5" ry="3.5" fill="#fef2f2" opacity=".9" transform="rotate( -6 45 68)"/>
  <ellipse cx="60" cy="65" rx="2.5" ry="3.5" fill="#fef2f2" opacity=".9" transform="rotate(  8 60 65)"/>
  <ellipse cx="74" cy="70" rx="2.5" ry="3.5" fill="#fef2f2" opacity=".9" transform="rotate( 14 74 70)"/>
  <ellipse cx="50" cy="80" rx="2"   ry="3"   fill="#fef2f2" opacity=".85"/>
  <ellipse cx="63" cy="80" rx="2"   ry="3"   fill="#fef2f2" opacity=".85" transform="rotate(8 63 80)"/>
  <ellipse cx="57" cy="92" rx="2"   ry="3"   fill="#fef2f2" opacity=".8"/>
</svg>
SVG;

    // ── AVOCADO ─────────────────────────────────────────────────────────────
    if (str_contains($n, 'avocado')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="av_{$uid}" cx="36%" cy="30%" r="70%">
      <stop offset="0%"   stop-color="#a3e635"/>
      <stop offset="55%"  stop-color="#4d7c0f"/>
      <stop offset="100%" stop-color="#1a2e05"/>
    </radialGradient>
    <radialGradient id="avf_{$uid}" cx="46%" cy="42%" r="60%">
      <stop offset="0%"   stop-color="#fef9c3"/>
      <stop offset="70%"  stop-color="#fde68a"/>
      <stop offset="100%" stop-color="#ca8a04"/>
    </radialGradient>
    <radialGradient id="avp_{$uid}" cx="35%" cy="35%" r="60%">
      <stop offset="0%"   stop-color="#b45309"/>
      <stop offset="100%" stop-color="#451a03"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="26" ry="5" fill="#1c1917" fill-opacity=".1"/>
  <!-- outer skin -->
  <path d="M60 14 Q84 36 84 70 Q84 98 60 104 Q36 98 36 70 Q36 36 60 14Z" fill="url(#av_{$uid})"/>
  <!-- inner flesh -->
  <path d="M60 30 Q76 50 76 70 Q76 92 60 98 Q44 92 44 70 Q44 50 60 30Z" fill="url(#avf_{$uid})"/>
  <!-- pit -->
  <circle cx="60" cy="70" r="16" fill="url(#avp_{$uid})"/>
  <!-- pit highlight -->
  <ellipse cx="54" cy="64" rx="6" ry="4" fill="#d97706" fill-opacity=".45" transform="rotate(-25 54 64)"/>
  <ellipse cx="56" cy="62" rx="3" ry="2" fill="#fef9c3" fill-opacity=".3" transform="rotate(-25 56 62)"/>
  <!-- skin highlight -->
  <ellipse cx="46" cy="44" rx="8" ry="5" fill="#d9f99d" fill-opacity=".35" transform="rotate(-20 46 44)"/>
</svg>
SVG;

    // ── PINEAPPLE ────────────────────────────────────────────────────────────
    if (str_contains($n, 'pineapple')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="pp_{$uid}" cx="36%" cy="32%" r="68%">
      <stop offset="0%"   stop-color="#fef08a"/>
      <stop offset="55%"  stop-color="#eab308"/>
      <stop offset="100%" stop-color="#854d0e"/>
    </radialGradient>
    <radialGradient id="pps_{$uid}" cx="25%" cy="28%" r="40%">
      <stop offset="0%"   stop-color="#fef9c3" stop-opacity=".55"/>
      <stop offset="100%" stop-color="#fef9c3" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="26" ry="5" fill="#1c1917" fill-opacity=".09"/>
  <!-- crown leaves (back) -->
  <path d="M44 40 Q36 14 42 8"  stroke="#15803d" stroke-width="5" fill="none" stroke-linecap="round"/>
  <path d="M52 36 Q46 10 52 5"  stroke="#16a34a" stroke-width="5" fill="none" stroke-linecap="round"/>
  <path d="M60 34 Q60  6 64 4"  stroke="#22c55e" stroke-width="5" fill="none" stroke-linecap="round"/>
  <path d="M68 36 Q74 10 68 5"  stroke="#16a34a" stroke-width="5" fill="none" stroke-linecap="round"/>
  <path d="M76 40 Q84 14 78 8"  stroke="#15803d" stroke-width="5" fill="none" stroke-linecap="round"/>
  <!-- body -->
  <ellipse cx="60" cy="74" rx="30" ry="38" fill="url(#pp_{$uid})"/>
  <ellipse cx="60" cy="74" rx="30" ry="38" fill="url(#pps_{$uid})"/>
  <!-- diamond skin pattern -->
  <g stroke="#a16207" stroke-width="1" stroke-opacity=".4" fill="none">
    <line x1="35" y1="50" x2="85" y2="98"/>
    <line x1="42" y1="44" x2="88" y2="88"/>
    <line x1="50" y1="40" x2="88" y2="76"/>
    <line x1="60" y1="37" x2="88" y2="62"/>
    <line x1="85" y1="50" x2="35" y2="98"/>
    <line x1="78" y1="44" x2="32" y2="88"/>
    <line x1="70" y1="40" x2="32" y2="76"/>
    <line x1="60" y1="37" x2="32" y2="62"/>
  </g>
  <!-- eye bumps -->
  <circle cx="60" cy="58" r="3.5" fill="#ca8a04" fill-opacity=".5"/>
  <circle cx="48" cy="68" r="3.5" fill="#ca8a04" fill-opacity=".5"/>
  <circle cx="72" cy="68" r="3.5" fill="#ca8a04" fill-opacity=".5"/>
  <circle cx="55" cy="80" r="3"   fill="#ca8a04" fill-opacity=".45"/>
  <circle cx="67" cy="80" r="3"   fill="#ca8a04" fill-opacity=".45"/>
</svg>
SVG;

    // ── PASSION FRUIT ────────────────────────────────────────────────────────
    if (str_contains($n, 'passion')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="pf_{$uid}" cx="38%" cy="33%" r="65%">
      <stop offset="0%"   stop-color="#e879f9"/>
      <stop offset="55%"  stop-color="#7e22ce"/>
      <stop offset="100%" stop-color="#3b0764"/>
    </radialGradient>
    <radialGradient id="pfs_{$uid}" cx="26%" cy="26%" r="42%">
      <stop offset="0%"   stop-color="#f5d0fe" stop-opacity=".6"/>
      <stop offset="100%" stop-color="#f5d0fe" stop-opacity="0"/>
    </radialGradient>
    <radialGradient id="pfi_{$uid}" cx="50%" cy="50%" r="55%">
      <stop offset="0%"   stop-color="#fef9c3"/>
      <stop offset="100%" stop-color="#fef08a"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="30" ry="5" fill="#1c1917" fill-opacity=".1"/>
  <circle cx="60" cy="64" r="44" fill="url(#pf_{$uid})"/>
  <circle cx="60" cy="64" r="44" fill="url(#pfs_{$uid})"/>
  <!-- inner flesh (cut view) -->
  <circle cx="60" cy="64" r="26" fill="#fef9c3"/>
  <circle cx="60" cy="64" r="22" fill="url(#pfi_{$uid})"/>
  <!-- segment lines -->
  <g stroke="#ca8a04" stroke-width="1" stroke-opacity=".7">
    <line x1="60" y1="42" x2="60" y2="86"/>
    <line x1="38" y1="64" x2="82" y2="64"/>
    <line x1="44" y1="48" x2="76" y2="80"/>
    <line x1="76" y1="48" x2="44" y2="80"/>
  </g>
  <!-- seeds at segment ends -->
  <circle cx="60" cy="42" r="4.5" fill="#92400e"/>
  <circle cx="60" cy="86" r="4.5" fill="#92400e"/>
  <circle cx="38" cy="64" r="4.5" fill="#92400e"/>
  <circle cx="82" cy="64" r="4.5" fill="#92400e"/>
  <circle cx="44" cy="48" r="3.5" fill="#92400e"/>
  <circle cx="76" cy="48" r="3.5" fill="#92400e"/>
  <circle cx="44" cy="80" r="3.5" fill="#92400e"/>
  <circle cx="76" cy="80" r="3.5" fill="#92400e"/>
  <!-- seed shine -->
  <circle cx="58" cy="40" r="1.5" fill="#fef3c7" fill-opacity=".6"/>
</svg>
SVG;

    // ── BANANA ───────────────────────────────────────────────────────────────
    if (str_contains($n, 'banana')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="bn1_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%"   stop-color="#fef08a"/>
      <stop offset="100%" stop-color="#ca8a04"/>
    </linearGradient>
    <linearGradient id="bn2_{$uid}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%"   stop-color="#fde047"/>
      <stop offset="100%" stop-color="#a16207"/>
    </linearGradient>
  </defs>
  <ellipse cx="52" cy="108" rx="28" ry="5" fill="#1c1917" fill-opacity=".09"/>
  <!-- stem -->
  <path d="M58 18 Q62 10 70 12" stroke="#92400e" stroke-width="3.5" fill="none" stroke-linecap="round"/>
  <!-- back banana (lower) -->
  <path d="M46 26 Q16 48 20 84 Q24 96 36 92 Q58 84 72 56 Q84 32 68 20 Q60 14 46 26Z"
        fill="url(#bn2_{$uid})" opacity=".75"/>
  <!-- front banana (main) -->
  <path d="M56 22 Q26 44 30 80 Q34 92 46 88 Q68 80 82 52 Q94 28 76 16 Q68 10 56 22Z"
        fill="url(#bn1_{$uid})"/>
  <!-- ridge lines -->
  <path d="M62 26 Q36 52 40 80" stroke="#a16207" stroke-width="1.5" fill="none" stroke-opacity=".45"/>
  <path d="M70 28 Q48 52 50 76" stroke="#a16207" stroke-width="1"   fill="none" stroke-opacity=".3"/>
  <!-- tip -->
  <ellipse cx="32" cy="84" rx="6" ry="4" fill="#854d0e" opacity=".6" transform="rotate(30 32 84)"/>
  <!-- highlight -->
  <ellipse cx="56" cy="42" rx="10" ry="6" fill="#fefce8" fill-opacity=".5" transform="rotate(-52 56 42)"/>
</svg>
SVG;

    // ── ORANGE ───────────────────────────────────────────────────────────────
    if (str_contains($n, 'orange') || str_contains($n, 'navel')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="or_{$uid}" cx="36%" cy="30%" r="68%">
      <stop offset="0%"   stop-color="#fed7aa"/>
      <stop offset="48%"  stop-color="#f97316"/>
      <stop offset="100%" stop-color="#9a3412"/>
    </radialGradient>
    <radialGradient id="ors_{$uid}" cx="24%" cy="24%" r="44%">
      <stop offset="0%"   stop-color="#fff7ed" stop-opacity=".65"/>
      <stop offset="100%" stop-color="#fff7ed" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="32" ry="5" fill="#1c1917" fill-opacity=".09"/>
  <circle cx="60" cy="66" r="44" fill="url(#or_{$uid})"/>
  <circle cx="60" cy="66" r="44" fill="url(#ors_{$uid})"/>
  <!-- peel texture dots -->
  <circle cx="40" cy="52" r="2" fill="#ea580c" fill-opacity=".3"/>
  <circle cx="54" cy="46" r="2" fill="#ea580c" fill-opacity=".3"/>
  <circle cx="70" cy="50" r="2" fill="#ea580c" fill-opacity=".3"/>
  <circle cx="80" cy="64" r="2" fill="#ea580c" fill-opacity=".3"/>
  <circle cx="78" cy="80" r="2" fill="#ea580c" fill-opacity=".3"/>
  <circle cx="64" cy="90" r="2" fill="#ea580c" fill-opacity=".3"/>
  <circle cx="44" cy="82" r="2" fill="#ea580c" fill-opacity=".3"/>
  <circle cx="36" cy="66" r="2" fill="#ea580c" fill-opacity=".3"/>
  <!-- navel -->
  <circle cx="60" cy="78" r="7"   fill="#c2410c" fill-opacity=".35"/>
  <circle cx="60" cy="78" r="4"   fill="#c2410c" fill-opacity=".5"/>
  <circle cx="60" cy="78" r="1.5" fill="#9a3412" fill-opacity=".7"/>
  <!-- stem -->
  <line x1="60" y1="22" x2="60" y2="14" stroke="#365314" stroke-width="2.5" stroke-linecap="round"/>
  <!-- leaf -->
  <path d="M60 14 Q72 6 78 12 Q70 20 60 14Z" fill="#4ade80"/>
  <path d="M60 14 Q70 8 76 12 Q69 18 60 14Z" fill="#22c55e"/>
  <line x1="60" y1="14" x2="76" y2="12" stroke="#15803d" stroke-width=".8" opacity=".5"/>
</svg>
SVG;

    // ── PAPAYA ───────────────────────────────────────────────────────────────
    if (str_contains($n, 'papaya')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="py_{$uid}" cx="36%" cy="28%" r="70%">
      <stop offset="0%"   stop-color="#fde68a"/>
      <stop offset="50%"  stop-color="#f97316"/>
      <stop offset="100%" stop-color="#c2410c"/>
    </radialGradient>
    <radialGradient id="pys_{$uid}" cx="26%" cy="26%" r="42%">
      <stop offset="0%"   stop-color="#fef9c3" stop-opacity=".55"/>
      <stop offset="100%" stop-color="#fef9c3" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="24" ry="5" fill="#1c1917" fill-opacity=".09"/>
  <!-- leaves -->
  <path d="M60 20 Q44  8 36 14 Q42 24 60 26Z" fill="#4ade80"/>
  <path d="M60 20 Q76  8 84 14 Q78 24 60 26Z" fill="#22c55e"/>
  <path d="M60 20 Q52 10 52  4 Q60 6 60 20Z"  fill="#86efac"/>
  <path d="M60 20 Q68 10 68  4 Q60 6 60 20Z"  fill="#86efac"/>
  <!-- body -->
  <path d="M38 32 Q32 60 36 84 Q42 106 60 110 Q78 106 84 84 Q88 60 82 32 Q72 20 60 22 Q48 20 38 32Z"
        fill="url(#py_{$uid})"/>
  <path d="M38 32 Q32 60 36 84 Q42 106 60 110 Q78 106 84 84 Q88 60 82 32 Q72 20 60 22 Q48 20 38 32Z"
        fill="url(#pys_{$uid})"/>
  <!-- seed cavity -->
  <ellipse cx="60" cy="68" rx="14" ry="20" fill="#9a3412" fill-opacity=".15"/>
  <!-- seeds -->
  <circle cx="57" cy="60" r="3.5" fill="#78350f" opacity=".8"/>
  <circle cx="64" cy="57" r="3.5" fill="#78350f" opacity=".8"/>
  <circle cx="60" cy="68" r="3.5" fill="#78350f" opacity=".8"/>
  <circle cx="55" cy="75" r="3"   fill="#78350f" opacity=".75"/>
  <circle cx="65" cy="74" r="3"   fill="#78350f" opacity=".75"/>
  <circle cx="60" cy="82" r="3"   fill="#78350f" opacity=".7"/>
</svg>
SVG;

    // ── LEMON ────────────────────────────────────────────────────────────────
    if (str_contains($n, 'lemon')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="lm_{$uid}" cx="36%" cy="30%" r="68%">
      <stop offset="0%"   stop-color="#fef9c3"/>
      <stop offset="55%"  stop-color="#eab308"/>
      <stop offset="100%" stop-color="#713f12"/>
    </radialGradient>
    <radialGradient id="lms_{$uid}" cx="24%" cy="24%" r="42%">
      <stop offset="0%"   stop-color="#fefce8" stop-opacity=".7"/>
      <stop offset="100%" stop-color="#fefce8" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="34" ry="5" fill="#1c1917" fill-opacity=".08"/>
  <!-- body -->
  <ellipse cx="60" cy="66" rx="44" ry="36" fill="url(#lm_{$uid})" transform="rotate(-8 60 66)"/>
  <ellipse cx="60" cy="66" rx="44" ry="36" fill="url(#lms_{$uid})" transform="rotate(-8 60 66)"/>
  <!-- pointy tips -->
  <ellipse cx="18" cy="64" rx="9" ry="6" fill="#ca8a04" transform="rotate(-8 18 64)"/>
  <ellipse cx="18" cy="64" rx="6" ry="4" fill="#fef08a" fill-opacity=".6" transform="rotate(-8 18 64)"/>
  <ellipse cx="102" cy="68" rx="9" ry="6" fill="#ca8a04" transform="rotate(-8 102 68)"/>
  <ellipse cx="102" cy="68" rx="6" ry="4" fill="#fef08a" fill-opacity=".6" transform="rotate(-8 102 68)"/>
  <!-- texture dots -->
  <circle cx="44" cy="56" r="1.8" fill="#a16207" fill-opacity=".3"/>
  <circle cx="58" cy="50" r="1.8" fill="#a16207" fill-opacity=".3"/>
  <circle cx="74" cy="58" r="1.8" fill="#a16207" fill-opacity=".3"/>
  <circle cx="76" cy="74" r="1.8" fill="#a16207" fill-opacity=".3"/>
  <circle cx="50" cy="76" r="1.8" fill="#a16207" fill-opacity=".3"/>
  <!-- leaf -->
  <path d="M72 30 Q86 22 92 30 Q84 40 72 30Z" fill="#4ade80" transform="rotate(28 72 30)"/>
  <path d="M72 30 Q84 24 90 30 Q83 38 72 30Z" fill="#22c55e" transform="rotate(28 72 30)"/>
  <line x1="62" y1="38" x2="78" y2="28" stroke="#15803d" stroke-width=".8" opacity=".5"/>
</svg>
SVG;

    // ── GUAVA ────────────────────────────────────────────────────────────────
    if (str_contains($n, 'guava')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="gv_{$uid}" cx="36%" cy="30%" r="68%">
      <stop offset="0%"   stop-color="#bbf7d0"/>
      <stop offset="55%"  stop-color="#16a34a"/>
      <stop offset="100%" stop-color="#14532d"/>
    </radialGradient>
    <radialGradient id="gvs_{$uid}" cx="25%" cy="24%" r="42%">
      <stop offset="0%"   stop-color="#dcfce7" stop-opacity=".6"/>
      <stop offset="100%" stop-color="#dcfce7" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="30" ry="5" fill="#1c1917" fill-opacity=".09"/>
  <circle cx="60" cy="66" r="42" fill="url(#gv_{$uid})"/>
  <circle cx="60" cy="66" r="42" fill="url(#gvs_{$uid})"/>
  <!-- calyx (flower end) -->
  <path d="M50 24 Q60 18 70 24 Q65 32 60 30 Q55 32 50 24Z" fill="#15803d"/>
  <path d="M46 28 Q55 18 63 26 Q58 32 55 28 Q51 30 46 28Z" fill="#166534"/>
  <path d="M74 28 Q65 18 57 26 Q62 32 65 28 Q69 30 74 28Z" fill="#166534"/>
  <!-- inner flesh hint -->
  <circle cx="60" cy="72" r="26" fill="#fb7185" fill-opacity=".2"/>
  <!-- seeds -->
  <circle cx="54" cy="68" r="3.5" fill="#9f1239" fill-opacity=".55"/>
  <circle cx="65" cy="65" r="3.5" fill="#9f1239" fill-opacity=".55"/>
  <circle cx="60" cy="76" r="3.5" fill="#9f1239" fill-opacity=".55"/>
  <circle cx="52" cy="78" r="2.5" fill="#9f1239" fill-opacity=".45"/>
  <circle cx="68" cy="76" r="2.5" fill="#9f1239" fill-opacity=".45"/>
</svg>
SVG;

    // ── DRAGON FRUIT ─────────────────────────────────────────────────────────
    if (str_contains($n, 'dragon')) return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="df_{$uid}" cx="36%" cy="30%" r="68%">
      <stop offset="0%"   stop-color="#f9a8d4"/>
      <stop offset="55%"  stop-color="#db2777"/>
      <stop offset="100%" stop-color="#831843"/>
    </radialGradient>
    <radialGradient id="dfs_{$uid}" cx="25%" cy="25%" r="42%">
      <stop offset="0%"   stop-color="#fce7f3" stop-opacity=".6"/>
      <stop offset="100%" stop-color="#fce7f3" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="30" ry="5" fill="#1c1917" fill-opacity=".09"/>
  <!-- crown leaves (spiky) -->
  <path d="M60 22 Q50  6 42 10 Q48 22 54 28Z" fill="#4ade80"/>
  <path d="M60 22 Q70  6 78 10 Q72 22 66 28Z" fill="#22c55e"/>
  <path d="M60 22 Q54  4 58  2 Q63  4 60 22Z" fill="#4ade80"/>
  <path d="M54 26 Q40 12 34 18 Q42 26 48 30Z" fill="#86efac"/>
  <path d="M66 26 Q80 12 86 18 Q78 26 72 30Z" fill="#86efac"/>
  <!-- body -->
  <ellipse cx="60" cy="74" rx="36" ry="42" fill="url(#df_{$uid})"/>
  <ellipse cx="60" cy="74" rx="36" ry="42" fill="url(#dfs_{$uid})"/>
  <!-- scale fins -->
  <path d="M36 56 Q28 48 32 40" stroke="#9d174d" stroke-width="2.5" fill="none" stroke-linecap="round"/>
  <path d="M84 56 Q92 48 88 40" stroke="#9d174d" stroke-width="2.5" fill="none" stroke-linecap="round"/>
  <path d="M34 72 Q24 66 28 58" stroke="#9d174d" stroke-width="2.5" fill="none" stroke-linecap="round"/>
  <path d="M86 72 Q96 66 92 58" stroke="#9d174d" stroke-width="2.5" fill="none" stroke-linecap="round"/>
  <path d="M38 88 Q30 84 32 76" stroke="#9d174d" stroke-width="2"   fill="none" stroke-linecap="round"/>
  <path d="M82 88 Q90 84 88 76" stroke="#9d174d" stroke-width="2"   fill="none" stroke-linecap="round"/>
  <!-- white flesh interior hint -->
  <ellipse cx="60" cy="76" rx="22" ry="28" fill="#fefce8" fill-opacity=".3"/>
  <!-- seeds -->
  <ellipse cx="52" cy="68" rx="2.5" ry="3.5" fill="#1c1917" fill-opacity=".65" transform="rotate(-10 52 68)"/>
  <ellipse cx="63" cy="65" rx="2.5" ry="3.5" fill="#1c1917" fill-opacity=".65" transform="rotate(  5 63 65)"/>
  <ellipse cx="68" cy="76" rx="2.5" ry="3.5" fill="#1c1917" fill-opacity=".65" transform="rotate( 18 68 76)"/>
  <ellipse cx="54" cy="80" rx="2"   ry="3"   fill="#1c1917" fill-opacity=".6"/>
  <ellipse cx="66" cy="84" rx="2"   ry="3"   fill="#1c1917" fill-opacity=".6" transform="rotate(12 66 84)"/>
</svg>
SVG;

    // ── DEFAULT ───────────────────────────────────────────────────────────────
    return <<<SVG
<svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <radialGradient id="gf_{$uid}" cx="36%" cy="30%" r="68%">
      <stop offset="0%"   stop-color="#fdba74"/>
      <stop offset="55%"  stop-color="#f97316"/>
      <stop offset="100%" stop-color="#c2410c"/>
    </radialGradient>
  </defs>
  <ellipse cx="62" cy="108" rx="28" ry="5" fill="#1c1917" fill-opacity=".09"/>
  <circle cx="60" cy="66" r="42" fill="url(#gf_{$uid})"/>
  <line x1="60" y1="24" x2="60" y2="15" stroke="#365314" stroke-width="2.5" stroke-linecap="round"/>
  <path d="M60 15 Q72 7 78 13 Q70 21 60 15Z" fill="#4ade80"/>
  <ellipse cx="44" cy="52" rx="11" ry="7" fill="#fff7ed" fill-opacity=".45" transform="rotate(-25 44 52)"/>
</svg>
SVG;
}
?>
