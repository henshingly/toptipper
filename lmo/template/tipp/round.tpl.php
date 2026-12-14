<style>
.toptipper {
  --tt-accent: #0a8fd1;
  --tt-bg: #ffffff;
  --tt-text: #1d2733;
  --tt-line: #d6e4ee;
  --tt-stripe: #f2f8fc;
  border-collapse: separate;
  border-spacing: 0;
  background: var(--tt-bg);
  color: var(--tt-text);
  font: 0.9rem/1.4 system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  border: 1px solid var(--tt-line);
  border-radius: 12px;
  overflow: hidden;
  min-width: 15rem;
  max-width: 100%;
}
.toptipper th,
.toptipper td {
  padding: 0.4rem 0.75rem;
}
.toptipper thead th {
  background: var(--tt-accent);
  text-align: center;
  font-size: 1rem;
}
.toptipper thead a {
  color: #fff;
  text-decoration: none;
  font-weight: 700;
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
}
.toptipper thead a:hover,
.toptipper thead a:focus {
  text-decoration: underline;
}
.toptipper .tt-head th {
  background: var(--tt-stripe);
  color: var(--tt-accent);
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  border-bottom: 1px solid var(--tt-line);
}
.toptipper tbody td {
  border-bottom: 1px solid var(--tt-line);
}
.toptipper tbody tr:nth-child(even) td {
  background: var(--tt-stripe);
}
.toptipper tbody tr:last-child td {
  border-bottom: 0;
}
.toptipper .tt-rank {
  text-align: center;
  font-variant-numeric: tabular-nums;
  width: 2.5rem;
}
.toptipper .tt-name {
  text-align: left;
}
.toptipper .tt-points {
  text-align: right;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
}
.toptipper tbody tr:nth-child(1) .tt-rank {
  box-shadow: inset 4px 0 0 #e0b400;
  font-weight: 700;
}
.toptipper tbody tr:nth-child(2) .tt-rank {
  box-shadow: inset 4px 0 0 #9aa5b1;
  font-weight: 700;
}
.toptipper tbody tr:nth-child(3) .tt-rank {
  box-shadow: inset 4px 0 0 #b87333;
  font-weight: 700;
}
.toptipper .tt-trend {
  font-size: 0.7em;
  vertical-align: middle;
  margin-left: 0.25rem;
  cursor: default;
}
.toptipper .tt-up {
  color: #1f9d55;
}
.toptipper .tt-down {
  color: #d64545;
}
.toptipper tfoot td {
  padding: 0.3rem 0.75rem;
  text-align: right;
  font-size: 0.75rem;
  color: #66737f;
  border-top: 1px solid var(--tt-line);
}
</style>
<table class="toptipper">
  <thead>
    <tr>
      <th colspan="3"><a href="<!--URLTipp-->"><!--gotoTipp--></a></th>
    </tr>
    <tr class="tt-head">
      <th scope="col" title="<!--LabelPlatz-->">#</th>
      <th scope="col" class="tt-name"><!--LabelName--></th>
      <th scope="col" class="tt-points"><!--LabelPunkte--></th>
    </tr>
  </thead>
  <tbody>
<!-- BEGIN Inhalt -->
    <tr>
      <td class="tt-rank"><!--Platz--></td>
      <td class="tt-name"><!--Name--> <!--Trend--></td>
      <td class="tt-points"><!--Punkte--></td>
    </tr>
<!-- END Inhalt -->
  </tbody>
  <tfoot>
    <tr>
      <td colspan="3"><!--LetzteAuswertung--></td>
    </tr>
  </tfoot>
</table>
