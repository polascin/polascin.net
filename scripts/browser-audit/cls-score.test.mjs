import assert from "node:assert/strict";
import test from "node:test";
import { CLS_LIMIT, clsScore } from "./cls-score.mjs";

test("CLS uses the highest session score", () => {
  assert.equal(clsScore([]), 0);
  assert.equal(
    clsScore([
      { t: 0, value: 0.02 },
      { t: 999.9, value: 0.03 },
      { t: 1999.9, value: 0.04 },
      { t: 2100, value: 0.02 },
    ]),
    0.06,
  );
});

test("a session window excludes shifts at its five-second boundary", () => {
  const shifts = Array.from({ length: 6 }, (_, index) => ({
    t: index * 900,
    value: 0.01,
  }));
  shifts.push({ t: 4999.9, value: 0.01 }, { t: 5000, value: 0.06 });
  assert.ok(Math.abs(clsScore(shifts) - 0.07) < 1e-10);
});

test("the full score can exceed the limit even when displayed at the limit", () => {
  const score = clsScore([
    { t: 50, value: 0.05001 },
    { t: 100, value: 0.05001 },
  ]);
  assert.ok(score > CLS_LIMIT);
  assert.equal(Number(score.toFixed(4)), CLS_LIMIT);
});
