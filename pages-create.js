// generate-pages-from-index.js
const fs = require("fs");
const path = require("path");

// 1) Read index.html
const INDEX = path.join(process.cwd(), "index.html");
if (!fs.existsSync(INDEX)) {
  console.error("❌ index.html not found in this folder.");
  process.exit(1);
}

const html = fs.readFileSync(INDEX, "utf8");

// 2) Find all hrefs that end with .html (relative links)
const hrefs = Array.from(
  html.matchAll(/href\s*=\s*"(?!https?:\/\/)([^"#?]+?\.html)"/gi)
)
  .map(m => m[1])
  .map(h => h.split("#")[0].split("?")[0]);

// 3) Make unique list (exclude index.html)
const unique = [...new Set(hrefs)].filter(
  f => f.toLowerCase() !== "index.html"
);

if (unique.length === 0) {
  console.log("No .html links found in index.html");
  process.exit(0);
}

let created = 0;

unique.forEach(relPath => {
  const filePath = path.join(process.cwd(), relPath);
  const dir = path.dirname(filePath);
  if (!fs.existsSync(dir)) fs.mkdirSync(dir, { recursive: true });

  if (fs.existsSync(filePath)) {
    console.log("↩  Exists, skipping:", relPath);
    return;
  }

  // Derive page title from filename
  const fileName = path.basename(relPath, ".html");
  const title = fileName
    .replace(/[-_]/g, " ")
    .replace(/\s+/g, " ")
    .trim()
    .replace(/\b\w/g, c => c.toUpperCase());

  // Create a simple HTML template (you can add navbar here later)
  const template = `



`;

  fs.writeFileSync(filePath, template.trim(), "utf8");
  console.log("✅ Created:", relPath);
  created++;
});

console.log(`\n✔ Done. ${created} file(s) created from index.html links.`);
