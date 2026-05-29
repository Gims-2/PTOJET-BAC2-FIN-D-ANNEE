import React from 'react';

interface UPLLogoProps {
  className?: string;
  size?: number | string;
}

export function UPLLogo({ className = '', size = 64 }: UPLLogoProps) {
  return (
    <svg 
      width={size} 
      height={size} 
      viewBox="0 0 120 120"
      fill="none" 
      xmlns="http://www.w3.org/2000/svg"
      className={`inline-block ${className}`}
    >
      <defs>
        {/* Gradients for high-end look */}
        <linearGradient id="shieldGold" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stopColor="#fbbf24" />
          <stop offset="50%" stopColor="#f59e0b" />
          <stop offset="100%" stopColor="#d97706" />
        </linearGradient>

        <linearGradient id="shieldBlue" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stopColor="#1e3a8a" />
          <stop offset="100%" stopColor="#1e1b4b" />
        </linearGradient>

        <linearGradient id="flameGrad" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0%" stopColor="#ef4444" />
          <stop offset="50%" stopColor="#f97316" />
          <stop offset="100%" stopColor="#f59e0b" />
        </linearGradient>

        <linearGradient id="innerFlame" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stopColor="#facc15" />
          <stop offset="100%" stopColor="#f97316" />
        </linearGradient>

        <filter id="glow" x="-20%" y="-20%" width="140%" height="140%">
          <feGaussianBlur stdDeviation="1.5" result="blur" />
          <feComposite in="SourceGraphic" in2="blur" operator="over" />
        </filter>
      </defs>

      {/* 1. Outer Gold Rings & Accent Circles */}
      <circle cx="60" cy="60" r="56" stroke="url(#shieldGold)" strokeWidth="1.5" />
      <circle cx="60" cy="60" r="52" stroke="#1e3a8a" strokeWidth="0.75" />
      <circle cx="60" cy="60" r="50" fill="url(#shieldBlue)" />

      {/* 2. Heraldic Shield Backdrop */}
      <path 
        d="M 32 34 Q 60 38 88 34 C 88 34 89 68 88 74 C 86.5 86 60 102 60 102 C 60 102 33.5 86 32 74 C 31 68 32 34 32 34 Z" 
        fill="#172554"
        stroke="url(#shieldGold)"
        strokeWidth="2.5"
        strokeLinejoin="round"
      />

      {/* 3. The Christian Cross (representing Protestant faith) */}
      <path 
        d="M 55 42 H 65 V 82 H 55 V 42 Z" 
        fill="#ffffff" 
        opacity="0.85" 
      />
      <path 
        d="M 43 51 H 77 V 61 H 43 V 51 Z" 
        fill="#ffffff" 
        opacity="0.85" 
      />

      {/* 4. The Burning Torch (Truth, Light, Freedom) */}
      {/* Handle / Stand */}
      <path 
        d="M 57 80 L 63 80 L 62 67 L 58 67 Z" 
        fill="url(#shieldGold)" 
        stroke="#78350f"
        strokeWidth="0.5"
      />
      <path 
        d="M 55 67 L 65 67 L 64 64 L 56 64 Z" 
        fill="url(#shieldGold)" 
      />
      <circle cx="60" cy="81.5" r="1.5" fill="url(#shieldGold)" />

      {/* Outer Flame (Orange-Red) */}
      <path 
        d="M 60 38 C 54 44 54 54 60 63 C 66 54 66 44 60 38 Z" 
        fill="url(#flameGrad)" 
        filter="url(#glow)"
      />

      {/* Inner Flame (Yellow-Gold) */}
      <path 
        d="M 60 44 C 56.5 48 56.5 54 60 59 C 63.5 54 63.5 48 60 44 Z" 
        fill="url(#innerFlame)" 
      />

      {/* 5. Emblem Text & Star Details */}
      {/* Small Stars in vacant quadrants */}
      <g fill="#fbbf24">
        {/* Left Star */}
        <path d="M 40 40 L 41.5 41.5 L 43 40 L 41.5 38.5 Z" />
        {/* Right Star */}
        <path d="M 80 40 L 81.5 41.5 L 83 40 L 81.5 38.5 Z" />
      </g>

      {/* Elegant bottom Ribbon/Banner for "VERITE ET LIBERTE" */}
      <path 
        d="M 22 84 Q 60 92 98 84 L 94 95 Q 60 102 26 95 Z" 
        fill="url(#shieldGold)" 
        stroke="#78350f" 
        strokeWidth="0.75" 
        strokeLinejoin="round"
      />
      
      {/* Banner Text label: "U.P.L." & "2002" styled nicely */}
      <text 
        x="60" 
        y="93" 
        fill="#1e1b4b" 
        fontSize="6.5" 
        fontWeight="bold" 
        fontFamily="sans-serif" 
        textAnchor="middle"
        letterSpacing="0.5"
      >
        VERITE * LIBERTE
      </text>

      {/* Central banner year */}
      <rect x="50" y="22" width="20" height="7" rx="1" fill="#f59e0b" stroke="#78350f" strokeWidth="0.5" />
      <text 
        x="60" 
        y="27.5" 
        fill="#1e1b4b" 
        fontSize="4.5" 
        fontWeight="extrabold" 
        fontFamily="monospace" 
        textAnchor="middle"
      >
        2002
      </text>
    </svg>
  );
}
