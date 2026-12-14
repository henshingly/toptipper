<style>
.tt-podium {
  --tt-accent: #0a8fd1;
  --tt-bg: #ffffff;
  --tt-card: #f2f8fc;
  --tt-text: #1d2733;
  --tt-muted: #66737f;
  --tt-line: #d6e4ee;
  --tt-gold: #e0b400;
  --tt-silver: #9aa5b1;
  --tt-bronze: #b87333;
  box-sizing: border-box;
  container-type: inline-size;
  max-width: 28rem;
  padding: 0.9rem;
  background: var(--tt-bg);
  color: var(--tt-text);
  border: 1px solid var(--tt-line);
  border-radius: 14px;
  font: 0.9rem/1.4 system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}
.tt-podium *,
.tt-podium *::before,
.tt-podium *::after {
  box-sizing: border-box;
}
.tt-podium .tt-title {
  margin: 0 0 0.75rem;
  text-align: center;
  font-size: 1rem;
  font-weight: 700;
}
.tt-podium .tt-title a {
  color: var(--tt-accent);
  text-decoration: none;
}
.tt-podium .tt-title a:hover,
.tt-podium .tt-title a:focus {
  text-decoration: underline;
}
.tt-podium .tt-list {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0.5rem;
  margin: 0;
  padding: 0;
  list-style: none;
}
.tt-podium .tt-item {
  display: grid;
  grid-template-columns: 2.2rem minmax(0, 1fr) auto;
  align-items: center;
  gap: 0.5rem;
  padding: 0.4rem 0.6rem;
  background: var(--tt-card);
  border-radius: 10px;
}
.tt-podium .tt-rank {
  font-variant-numeric: tabular-nums;
  color: var(--tt-muted);
  text-align: center;
}
.tt-podium .tt-name {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.tt-podium .tt-points {
  font-weight: 700;
  font-variant-numeric: tabular-nums;
}
.tt-podium .tt-unit {
  font-weight: 400;
  font-size: 0.75em;
  color: var(--tt-muted);
}
.tt-podium .tt-item:nth-child(n+4) {
  grid-column: 1 / -1;
}
/* Places 1 to 3: cards, place 1 in the middle and larger */
.tt-podium .tt-item:nth-child(-n+3) {
  grid-template-columns: 1fr;
  justify-items: center;
  gap: 0.15rem;
  padding: 0.7rem 0.4rem;
  text-align: center;
  border-top: 4px solid var(--tt-silver);
}
.tt-podium .tt-item:nth-child(-n+3) .tt-name {
  max-width: 100%;
  font-weight: 700;
}
.tt-podium .tt-item:nth-child(-n+3) .tt-rank {
  display: inline-block;
  min-width: 1.8rem;
  padding: 0.05rem 0.4rem;
  border-radius: 999px;
  background: var(--tt-silver);
  color: #fff;
  font-weight: 700;
}
.tt-podium .tt-item:nth-child(1) {
  grid-column: 2;
  grid-row: 1;
  padding-top: 1.1rem;
  padding-bottom: 1.1rem;
  border-top-color: var(--tt-gold);
}
.tt-podium .tt-item:nth-child(1) .tt-rank {
  background: var(--tt-gold);
}
.tt-podium .tt-item:nth-child(1) .tt-points {
  font-size: 1.25rem;
}
.tt-podium .tt-item:nth-child(2) {
  grid-column: 1;
  grid-row: 1;
  align-self: end;
}
.tt-podium .tt-item:nth-child(3) {
  grid-column: 3;
  grid-row: 1;
  align-self: end;
  border-top-color: var(--tt-bronze);
}
.tt-podium .tt-item:nth-child(3) .tt-rank {
  background: var(--tt-bronze);
}
.tt-podium .tt-trend {
  margin-left: 0.2rem;
  font-size: 0.7em;
  vertical-align: middle;
  cursor: default;
}
.tt-podium .tt-up {
  color: #1f9d55;
}
.tt-podium .tt-down {
  color: #d64545;
}
.tt-podium .tt-foot {
  margin-top: 0.7rem;
  text-align: right;
  font-size: 0.75rem;
  color: var(--tt-muted);
}
/* Narrow containers (sidebar, mobile): the cards are stacked */
@container (max-width: 22rem) {
  .tt-podium .tt-item:nth-child(-n+3) {
    grid-column: 1 / -1;
    grid-row: auto;
    grid-template-columns: 2.2rem minmax(0, 1fr) auto;
    justify-items: stretch;
    gap: 0.5rem;
    padding: 0.5rem 0.6rem;
    text-align: left;
    align-self: auto;
  }
  .tt-podium .tt-item:nth-child(1) .tt-points {
    font-size: 1rem;
  }
  .tt-podium .tt-item:nth-child(-n+3) .tt-rank {
    min-width: 0;
    padding: 0.05rem 0.3rem;
  }
  .tt-podium .tt-unit {
    display: none;
  }
}
/* Dark mode: only in a dark LMO page (class lmo-darkmode) or with the class tt-dark */
@media (prefers-color-scheme: dark) {
  .lmo-darkmode:not(.lmo-theme-light) .tt-podium {
    --tt-bg: #14171c;
    --tt-card: #1d222b;
    --tt-text: #e2e5ea;
    --tt-muted: #9aa4b2;
    --tt-line: #3a4150;
    --tt-accent: #8ab4f8;
  }
}
.lmo-darkmode.lmo-theme-dark .tt-podium,
.tt-podium.tt-dark {
  --tt-bg: #14171c;
  --tt-card: #1d222b;
  --tt-text: #e2e5ea;
  --tt-muted: #9aa4b2;
  --tt-line: #3a4150;
  --tt-accent: #8ab4f8;
}
</style>
<div class="tt-podium">
  <div class="tt-title"><a href="<!--URLTipp-->"><!--gotoTipp--></a></div>
  <ol class="tt-list">
<!-- BEGIN Inhalt -->
    <li class="tt-item">
      <span class="tt-rank" title="<!--LabelPlatz-->"><!--Platz--></span>
      <span class="tt-name"><!--Name--><!--Trend--></span>
      <span class="tt-points"><!--Punkte--> <span class="tt-unit"><!--LabelPunkte--></span></span>
    </li>
<!-- END Inhalt -->
  </ol>
  <div class="tt-foot"><!--LetzteAuswertung--></div>
</div>
