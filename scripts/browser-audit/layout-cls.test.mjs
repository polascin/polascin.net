import assert from "node:assert/strict";
import { execFile } from "node:child_process";
import { once } from "node:events";
import { mkdtemp, readFile, rm } from "node:fs/promises";
import { createServer } from "node:http";
import os from "node:os";
import path from "node:path";
import test from "node:test";
import { fileURLToPath } from "node:url";
import { promisify } from "node:util";

test("the layout audit fails when the unrounded CLS exceeds the limit", async () => {
  const output = await mkdtemp(path.join(os.tmpdir(), "polascin-layout-test-"));
  const server = createServer((_request, response) => {
    response.writeHead(200, { "Content-Type": "text/html; charset=utf-8" });
    response.end(`<!doctype html><html lang="sk"><head><title>CLS</title></head>
      <body><h1>CLS</h1><div id="cookie-consent-container">
      <div class="cookie-banner">Test</div></div>
      <script>window.__shifts.push({t: 50, value: 0.05001}, {t: 100, value: 0.05001});</script>
      </body></html>`);
  });
  server.listen(0, "127.0.0.1");
  try {
    await once(server, "listening");
    const audit = fileURLToPath(new URL("./layout-audit.mjs", import.meta.url));
    await assert.rejects(
      promisify(execFile)(process.execPath, [audit], {
        env: {
          ...process.env,
          BASE_URL: `http://127.0.0.1:${server.address().port}`,
          LANGS: "sk",
          AUDIT_OUT: output,
          LOCAL_ROOT: "",
        },
        timeout: 30000,
      }),
      { code: 1, stdout: /CLS>0\.1.*\n.*\nROZLOŽENIE NÁLEZY: 1/ },
    );
    const report = JSON.parse(
      await readFile(path.join(output, "layout.json"), "utf8"),
    );
    assert.ok(report.sk.checks.cls > 0.1);
    assert.equal(report.sk.checks.cls.toFixed(4), "0.1000");
  } finally {
    server.close();
    await rm(output, { recursive: true, force: true });
  }
});
