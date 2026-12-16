/* Generated from src/button-design.ts. Do not edit. */
(function(){
/* Shared NiceMenu button design source, extracted from reservation-button-design.ts. */
const defaultButtonFont = '"Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
function buttonDesign(value, legacy = {}) {
    const v = value && typeof value === "object" ? value : {};
    const color = (key, fallback, transparent = false) => {
        const c = String(v[key] ?? fallback);
        return /^#[0-9a-f]{6}$/i.test(c) || (transparent && c === "transparent") ? c : fallback;
    };
    const oldColor = (key, fallback) => /^#[0-9a-f]{6}$/i.test(String(legacy[key] ?? "")) ? String(legacy[key]) : fallback;
    const number = (key, fallback, min, max) => {
        const n = v[key] === "" || v[key] == null ? fallback : Number(v[key]);
        return Number.isFinite(n) ? Math.round(Math.max(min, Math.min(max, n)) * 10) / 10 : fallback;
    };
    const background = color("background", oldColor("reservation_widget_button_color", "#163c64"), true);
    const text = color("color", oldColor("reservation_widget_button_text_color", "#ffffff"));
    const border = color("borderColor", background === "transparent" ? "#163c64" : background, true);
    const family = String(v.fontFamily ?? defaultButtonFont).trim();
    return { background, color: text, borderColor: border,
        hoverBackground: color("hoverBackground", background, true), hoverColor: color("hoverColor", text), hoverBorderColor: color("hoverBorderColor", border, true),
        fontFamily: /^[a-z0-9 ,'"-]{1,120}$/i.test(family) ? family : defaultButtonFont,
        fontSize: number("fontSize", 18, 12, 64), fontWeight: number("fontWeight", 600, 100, 900), letterSpacing: number("letterSpacing", 0, -2, 10),
        uppercase: v.uppercase === true, radius: number("radius", (legacy.reservation_widget_button_radius != null && legacy.reservation_widget_button_radius !== "" && Number.isFinite(Number(legacy.reservation_widget_button_radius)) ? Math.max(0, Math.min(32, Number(legacy.reservation_widget_button_radius))) : 12), 0, 100),
        borderWidth: number("borderWidth", 2, 0, 12), paddingY: number("paddingY", 14, 0, 80), paddingX: number("paddingX", 24, 0, 120), fullWidth: v.fullWidth === true,
        transitionMs: number("transitionMs", 200, 0, 2000) };
}
function buttonStyle(d) {
    return `--nm-bg:${d.background};--nm-text:${d.color};--nm-border:${d.borderColor};--nm-hover-bg:${d.hoverBackground};--nm-hover-text:${d.hoverColor};--nm-hover-border:${d.hoverBorderColor};--nm-transition:${d.transitionMs}ms;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;max-width:100%;min-height:44px;width:${d.fullWidth ? "100%" : "auto"};padding:${d.paddingY}px ${d.paddingX}px;font-family:${d.fontFamily};font-size:${d.fontSize}px;font-weight:${d.fontWeight};line-height:1.3;letter-spacing:${d.letterSpacing}px;text-transform:${d.uppercase ? "uppercase" : "none"};text-align:center;text-decoration:none;white-space:normal;overflow-wrap:anywhere;border-width:${d.borderWidth}px;border-style:solid;border-radius:${d.radius}px;cursor:pointer`;
}

window.NiceMenuButtonDesign = { buttonDesign, buttonStyle };
}());
