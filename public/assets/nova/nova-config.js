/**
 * Nova — config Astral Blog (CDN, sans nova:publish).
 * Premium × orange + canvas pale.
 */
window.NovaConfig = {
  univers: 'premium',
  theme: 'orange',
  mode: 'light',
  canvas: 'pale',
  storageKey: 'astral-blog-nova-mode',
  source: 'cdn',
  version: '1.5.0',
  assets: {
    cdn: {
      css: 'https://cdn.jsdelivr.net/gh/astral-php/astral-nova-css@1.5.0/dist/nova.min.css',
      icons: 'https://cdn.jsdelivr.net/gh/astral-php/astral-nova-icons@1.0.0/dist/nova-icons.css',
      js: 'https://cdn.jsdelivr.net/gh/astral-php/astral-nova-css@1.5.0/dist/nova.iife.min.js',
    },
    local: {
      css: '/assets/nova/nova.css',
      icons: '/assets/nova/nova-icons.css',
      js: '/assets/nova/nova.iife.min.js',
    },
  },
};
