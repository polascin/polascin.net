export const CLS_LIMIT = 0.1;

// CLS is the highest score of a session window of layout shifts.
// The observer supplies entries in time order and excludes recent user input.
export function clsScore(shifts) {
  let maximum = 0;
  let current = 0;
  let start = -Infinity;
  let previous = -Infinity;
  for (const { t, value } of shifts) {
    if (t - previous >= 1000 || t - start >= 5000) {
      start = t;
      current = 0;
    }
    previous = t;
    current += value;
    maximum = Math.max(maximum, current);
  }
  return maximum;
}
