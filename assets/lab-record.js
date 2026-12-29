/* Fill-in lab record card.
 *
 * Markup (see templates/_lab-record-template.qmd):
 *   .lab-card      holds a two-column table: field label | suggested value.
 *                  This script turns it into a form. Without JavaScript the
 *                  table itself stays readable.
 *   .lab-identity  holds the record's heading table. Typed values go into the
 *                  row with the same label, or into a new row.
 *   [data-field=x] anywhere in the page shows the typed value of field x.
 *
 * Everything stays in this browser's localStorage. Nothing is sent anywhere.
 */
(function () {
  "use strict";

  const PREFIX = "wp-lab:";
  const SHARED = ["student-name", "roll-number"];       // same on every page
  const LONG = ["aim", "procedure", "sample-ui-notes", "result"];
  const ROW_ALIAS = { "execution-date": "date" };       // card label -> record row
  const PAGE_KEY = PREFIX + location.pathname.replace(/index\.html$/, "").replace(/\.html$/, "");
  const SHARED_KEY = PREFIX + "student";

  const slug = (s) => s.trim().toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");

  function load(key) {
    try { return JSON.parse(localStorage.getItem(key)) || {}; } catch (e) { return {}; }
  }
  function save(key, value) {
    try { localStorage.setItem(key, JSON.stringify(value)); return true; } catch (e) { return false; }
  }
  function el(tag, props, ...children) {
    const node = Object.assign(document.createElement(tag), props || {});
    node.append(...children);
    return node;
  }

  // ---------- page -> Markdown ----------
  const esc = (s) => s.replace(/([\\`*_<>[\]])/g, "\\$1");

  function inline(node) {
    let out = "";
    node.childNodes.forEach((n) => {
      if (n.nodeType === Node.TEXT_NODE) { out += esc(n.textContent.replace(/\s+/g, " ")); return; }
      if (n.nodeType !== Node.ELEMENT_NODE || n.matches("button, .anchorjs-link, script")) return;
      switch (n.tagName) {
        case "CODE": out += "`" + n.textContent + "`"; break;
        case "STRONG": case "B": out += "**" + inline(n) + "**"; break;
        case "EM": case "I": out += "*" + inline(n) + "*"; break;
        case "BR": out += "  \n"; break;
        case "IMG": out += "![" + esc(n.alt) + "](" + n.src + ")"; break;
        case "A": out += "[" + inline(n) + "](" + n.href + ")"; break;
        default: out += inline(n);
      }
    });
    return out;
  }

  function codeBlock(pre) {
    const code = pre.querySelector("code") || pre;
    const lang = ["php", "html", "css", "javascript", "sql", "apache", "bash", "ini"]
      .find((l) => pre.classList.contains(l) || code.classList.contains(l)) || "";
    return "```" + lang + "\n" + code.textContent.replace(/\n$/, "") + "\n```\n\n";
  }

  function list(node) {
    let n = node.start || 1;
    return Array.from(node.children).map((li) => {
      const marker = node.tagName === "OL" ? n++ + ". " : "- ";
      const text = blocks(li).trim().replace(/\n(?=.)/g, "\n" + " ".repeat(marker.length));
      return marker + text;
    }).join("\n") + "\n\n";
  }

  function table(node) {
    const rows = Array.from(node.rows).filter((r) => r.textContent.trim());
    if (!rows.length) return "";
    const line = (cells) => "| " + cells.join(" | ") + " |\n";
    const cells = rows.map((r) => Array.from(r.cells)
      .map((c) => inline(c).trim().replace(/\|/g, "\\|").replace(/\s*\n\s*/g, " ")));
    const hasHead = node.tHead && node.tHead.textContent.trim();
    const head = hasHead ? cells.shift() : cells[0].map(() => " ");
    return line(head) + line(head.map(() => "---")) + cells.map(line).join("") + "\n";
  }

  function blocks(node) {
    let out = "";
    let run = "";                                        // loose inline content
    const flush = () => { if (run.trim()) out += run.trim() + "\n\n"; run = ""; };
    node.childNodes.forEach((n) => {
      if (n.nodeType === Node.TEXT_NODE) { run += esc(n.textContent.replace(/\s+/g, " ")); return; }
      if (n.nodeType !== Node.ELEMENT_NODE) return;
      if (n.matches(".lab-card, script, style, button, .anchorjs-link")) return;
      if (n.matches(".lab-long")) { flush(); out += (n.textContent.trim() || "______") + "\n\n"; return; }
      if (n.matches(".code-with-filename-file")) { flush(); out += "**" + esc(n.textContent.trim()) + "**\n\n"; return; }
      if (/^H[1-6]$/.test(n.tagName)) {
        flush(); out += "#".repeat(+n.tagName[1]) + " " + inline(n).trim() + "\n\n";
      } else if (n.tagName === "P" || n.tagName === "FIGCAPTION") { flush(); out += inline(n).trim() + "\n\n"; }
      else if (n.tagName === "PRE") { flush(); out += codeBlock(n); }
      else if (n.tagName === "OL" || n.tagName === "UL") { flush(); out += list(n); }
      else if (n.tagName === "TABLE") { flush(); out += table(n); }
      else if (["DIV", "SECTION", "FIGURE"].includes(n.tagName)) { flush(); out += blocks(n); }
      else {                                             // inline element between text nodes
        const holder = document.createElement("span");
        holder.append(n.cloneNode(true));
        run += inline(holder);
      }
    });
    flush();
    return out;
  }

  const toMarkdown = (section) => blocks(section).replace(/\n{3,}/g, "\n\n").trim() + "\n";

  // ---------- the card ----------
  function setup(card) {
    const record = document.getElementById("lab-record");
    const source = card.querySelector("table");
    if (!record || !source) return;

    const page = load(PAGE_KEY);
    const shared = load(SHARED_KEY);
    const fields = [];
    const grid = el("div", { className: "lab-card-fields" });

    Array.from(source.tBodies[0].rows).forEach((row) => {
      const label = row.cells[0].textContent.trim();
      const suggested = row.cells[1].textContent.trim();
      const key = slug(label);
      const long = LONG.includes(key);
      const input = el(long ? "textarea" : "input", { id: "lab-" + key, autocomplete: "off" });
      if (long) input.rows = key === "procedure" ? 8 : 3;
      else input.type = key === "execution-date" ? "date" : "text";
      if (suggested) input.placeholder = "Suggested: " + suggested;
      input.value = (SHARED.includes(key) ? shared : page)[key] || "";
      grid.append(el("div", { className: long ? "long" : "" },
        el("label", { htmlFor: input.id, textContent: label }), input));
      fields.push({ key, label, suggested, long, input });
    });

    const status = el("p", { className: "lab-card-status" });
    status.setAttribute("role", "status");
    const say = (text) => { status.textContent = text; };

    const button = (text, primary, action) => {
      const b = el("button", { type: "button", textContent: text,
        className: "btn btn-sm " + (primary ? "btn-primary" : "btn-outline-secondary") });
      b.addEventListener("click", action);
      return b;
    };

    const shown = (f) => {
      const v = f.input.value.trim();
      return f.input.type === "date" && v ? v.split("-").reverse().join("-") : v;
    };

    // Rows and [data-field] elements remember their original text, so that
    // clearing a field brings it back.
    const identity = record.querySelector(".lab-identity table");
    const targets = new Map();
    fields.forEach((f) => {
      const found = Array.from(document.querySelectorAll('[data-field="' + f.key + '"]'));
      if (!f.long && identity) {
        const want = ROW_ALIAS[f.key] || f.key;
        let row = Array.from(identity.rows).find((r) => slug(r.cells[0].textContent) === want);
        if (!row) {
          row = identity.tBodies[0].insertRow();
          row.append(el("td", { textContent: f.label }), el("td"));
        }
        found.push(row.cells[1]);
      }
      targets.set(f.key, found.map((node) => ({ node, original: node.textContent })));
    });

    function show() {
      fields.forEach((f) => targets.get(f.key).forEach((t) => {
        t.node.textContent = shown(f) || t.original;
      }));
    }

    function store() {
      const p = {};
      const s = load(SHARED_KEY);
      fields.forEach((f) => { (SHARED.includes(f.key) ? s : p)[f.key] = f.input.value; });
      const ok = save(PAGE_KEY, p) && save(SHARED_KEY, s);
      say(ok ? "Saved in this browser." : "This browser is blocking storage. Download the record before you close the page.");
      show();
    }
    grid.addEventListener("input", store);

    const fileName = () => {
      const roll = fields.find((f) => f.key === "roll-number");
      const base = slug(document.title.split("–")[0]) || "lab-record";
      const r = roll ? slug(roll.input.value) : "";
      return (r ? r + "-" : "") + base + ".md";
    };

    const actions = el("div", { className: "lab-card-actions" },
      button("Print or save as PDF", true, () => {
        document.body.classList.add("print-lab-record");
        window.addEventListener("afterprint",
          () => document.body.classList.remove("print-lab-record"), { once: true });
        window.print();
      }),
      button("Copy Markdown", false, async () => {
        try {
          await navigator.clipboard.writeText(toMarkdown(record));
          say("Copied. Paste it into your record file.");
        } catch (e) { say("The browser blocked copying. Use Download Markdown."); }
      }),
      button("Download Markdown", false, () => {
        const url = URL.createObjectURL(new Blob([toMarkdown(record)], { type: "text/markdown" }));
        const a = el("a", { href: url, download: fileName() });
        document.body.append(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        say("Downloaded " + fileName() + ".");
      }));
    if (fields.some((f) => f.suggested)) {
      actions.append(button("Use suggested values", false, () => {
        fields.forEach((f) => { if (f.suggested && !f.input.value) f.input.value = f.suggested; });
        store();
      }));
    }
    actions.append(button("Clear", false, () => {
      if (!confirm("Clear everything you typed on this page, and your name and roll number?")) return;
      fields.forEach((f) => { f.input.value = ""; });
      try { localStorage.removeItem(PAGE_KEY); localStorage.removeItem(SHARED_KEY); } catch (e) { /* storage blocked */ }
      show();
      say("Cleared.");
    }));

    source.replaceWith(grid, actions, status);
    show();
  }

  function init() { document.querySelectorAll(".lab-card").forEach(setup); }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init);
  else init();
})();
