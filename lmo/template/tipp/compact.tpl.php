<style>
.tt-compact {
  --tt-accent: #0a8fd1;
  --tt-text: #1d2733;
  --tt-muted: #66737f;
  --tt-line: #d6e4ee;
  margin: 0;
  padding: 0;
  max-width: 18rem;
  color: var(--tt-text);
  font: 0.85rem/1.35 system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}
.tt-compact .tt-title {
  margin-bottom: 0.2rem;
  font-weight: 700;
}
.tt-compact .tt-title a {
  color: var(--tt-accent);
  text-decoration: none;
}
.tt-compact .tt-title a:hover,
.tt-compact .tt-title a:focus {
  text-decoration: underline;
}
.tt-compact ol {
  margin: 0;
  padding: 0;
  list-style: none;
}
.tt-compact li {
  display: flex;
  align-items: baseline;
  gap: 0.4rem;
  padding: 0.15rem 0;
  border-bottom: 1px solid var(--tt-line);
}
.tt-compact li:last-child {
  border-bottom: 0;
}
.tt-compact .tt-rank {
  flex: 0 0 1.6rem;
  color: var(--tt-muted);
  text-align: right;
  font-variant-numeric: tabular-nums;
}
.tt-compact .tt-name {
  flex: 1 1 auto;
  min-width: 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.tt-compact .tt-points {
  flex: 0 0 auto;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
}
.tt-compact .tt-trend {
  margin-left: 0.2rem;
  font-size: 0.7em;
  cursor: default;
}
.tt-compact .tt-up {
  color: #1f9d55;
}
.tt-compact .tt-down {
  color: #d64545;
}
.tt-compact .tt-foot {
  margin-top: 0.2rem;
  font-size: 0.75em;
  color: var(--tt-muted);
}
@media (prefers-color-scheme: dark) {
  .lmo-darkmode:not(.lmo-theme-light) .tt-compact {
    --tt-text: #e2e5ea;
    --tt-muted: #9aa4b2;
    --tt-line: #3a4150;
    --tt-accent: #8ab4f8;
  }
}
.lmo-darkmode.lmo-theme-dark .tt-compact,
.tt-compact.tt-dark {
  --tt-text: #e2e5ea;
  --tt-muted: #9aa4b2;
  --tt-line: #3a4150;
  --tt-accent: #8ab4f8;
}
</style>
<div class="tt-compact">
  <div class="tt-title"><a href="<!--URLTipp-->"><!--gotoTipp--></a></div>
  <ol>
<!-- BEGIN Inhalt -->
    <li>
      <span class="tt-rank" title="<!--LabelPlatz-->"><!--Platz--></span>
      <span class="tt-name"><!--Name--><!--Trend--></span>
      <span class="tt-points" title="<!--LabelPunkte-->"><!--Punkte--></span>
    </li>
<!-- END Inhalt -->
  </ol>
  <div class="tt-foot"><!--LetzteAuswertung--></div>
</div>
