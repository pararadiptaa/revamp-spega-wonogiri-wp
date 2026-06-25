tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                "on-secondary": "#ffffff",
                "primary-soft": "#ebeaff",
                "glass-overlay": "rgba(255, 255, 255, 0.2)",
                "divider": "#e5e5e5",
                "ink-muted": "#5e5e5e",
                "canvas-white": "#ffffff",
                "primary-hover": "#120cc2",
                "surface-container-high": "#e5e5e5",
                "surface-container-low": "#fafafa",
                "surface-variant": "#e5e5e5",
                "surface-container-lowest": "#ffffff",
                "on-background": "#0A0A0A",
                "surface-container": "#f0f0f0",
                "surface": "#F5F5F5",
                "on-primary": "#ffffff",
                "on-surface-variant": "#5e5e5e",
                "primary": "#1A13FF",
                "outline": "#d1d5db",
                "outline-variant": "#bbcabb",
                "on-surface": "#0A0A0A",
                "background": "#F5F5F5",
                "ink": "#0A0A0A",
                "accent-yellow": "#F6F21D",
                "accent-red": "#E21C23",
                "error": "#E21C23",
                "surface-bright": "#ffffff"
            },
            borderRadius: {
                DEFAULT: "1rem",
                lg: "2rem",
                xl: "3rem",
                full: "9999px"
            },
            spacing: {
                lg: "32px",
                md: "24px",
                xs: "8px",
                section: "120px",
                xl: "48px",
                sm: "16px",
                xxl: "80px"
            },
            fontFamily: {
                "display-hero": ["'Plus Jakarta Sans', 'Outfit', sans-serif"],
                "heading-card": ["'Plus Jakarta Sans', 'Outfit', sans-serif"],
                "body-lead": ["'Inter', sans-serif"],
                "display-hero-mobile": ["Plus Jakarta Sans"],
                "display-lg": ["'Plus Jakarta Sans', 'Outfit', sans-serif"],
                "body": ["'Inter', sans-serif"],
                "button-label": ["'Inter', sans-serif"],
                "tag-label": ["'Inter', sans-serif"]
            },
            fontSize: {
                "display-hero": ["88px", { lineHeight: "1.05", letterSpacing: "-0.04em", fontWeight: "800" }],
                "heading-card": ["24px", { lineHeight: "1.3", fontWeight: "700" }],
                "body-lead": ["18px", { lineHeight: "1.6", fontWeight: "400" }],
                "display-hero-mobile": ["48px", { lineHeight: "1.1", letterSpacing: "-0.03em", fontWeight: "800" }],
                "display-lg": ["48px", { lineHeight: "1.15", letterSpacing: "-0.02em", fontWeight: "700" }],
                "body": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
                "button-label": ["14px", { lineHeight: "1.0", letterSpacing: "0.05em", fontWeight: "600" }],
                "tag-label": ["12px", { lineHeight: "1.0", letterSpacing: "0.02em", fontWeight: "600" }]
            }
        }
    }
}
