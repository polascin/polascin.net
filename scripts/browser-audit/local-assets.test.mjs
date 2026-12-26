import assert from "node:assert/strict";
import { once } from "node:events";
import { readFileSync } from "node:fs";
import { createServer } from "node:http";
import path from "node:path";
import { fileURLToPath } from "node:url";

const root = fileURLToPath(new URL("../../", import.meta.url));
const originBody = "<title>Local asset audit fixture</title>";
const server = createServer((_request, response) => {
  response.writeHead(200, { "Content-Type": "text/html; charset=utf-8" });
  response.end(originBody);
});
server.listen(0, "127.0.0.1");
await once(server, "listening");
let browser;
try {
  process.env.BASE_URL = `http://127.0.0.1:${server.address().port}`;
  process.env.LOCAL_ROOT = root;
  const { launch, newLog, newPage, BASE } = await import("./lib.mjs");
  const launched = await launch();
  browser = launched.browser;
  const page = await newPage(browser, launched.ua, newLog());
  await page.goto(BASE);

  for (const [file, type] of [
    ["css/fonts.css", "text/css"],
    ["css/icons.css", "text/css"],
    ["css/styles.css", "text/css"],
    ["js/clarity-consent.css", "text/css"],
    ["js/clarity-consent.js", "application/javascript"],
    ["js/consent-default.js", "application/javascript"],
    ["js/main.js", "application/javascript"],
    ["js/responsive-banner.js", "application/javascript"],
  ]) {
    const expected = readFileSync(path.join(root, file), "utf8");
    for (const suffix of ["", "?v=revision"]) {
      const [body, contentType] = await page.evaluate(async (url) => {
        const response = await fetch(url);
        return [await response.text(), response.headers.get("content-type")];
      }, `/${file}${suffix}`);
      assert.equal(contentType, `${type}; charset=utf-8`, file + suffix);
      assert.equal(body, expected, file + suffix);
    }
  }
  assert.equal(
    await page.evaluate(() => fetch("/js/main.js.extra").then((r) => r.text())),
    originBody,
  );
  console.log("OK: lokálne zdroje, verzie URL, typy obsahu a presná cesta.");
} finally {
  await browser?.close();
  server.close();
}
