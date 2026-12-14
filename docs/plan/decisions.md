# Decisions for the overnight runs

Runs read this file. Update it when the user decides something.

font: Outfit   (default until the user chooses at Gate 2 on Monday evening)
demo: Wednesday 16 December 2026, full scope (all five brands)
products: start from the manufacturer ranges (Yeastar, Yealink, Grandstream, Fanvil, Sangoma)
quote fields: number of users, number of sites, cloud or on-site, installation needed, contact details
quote recipients: sales@skywavetech.co.zm (already on the homepage), plus the Odoo CRM address when the Odoo
  administrator creates it. Runs keep using the test address from config; the real address goes into
  app/config.php only at task 2.8, after testing.
support response target: 30 minutes (first response; confirm whether it applies to all priorities)
support hours: not confirmed yet (the user is confirming)
support option (D5): not decided yet; recommendation B, A as fallback
merging: runs merge into claude/demo-build only; the user approves merging into beta
menu addition (14 Dec, on master as 7f1874f): a 'Cybersecurity' tab after Fish Africa, linking to /cybersecurity
  (cybersecurity.php + public/css/cybersecurity.css). Merge master into the build and add the tab to the shared menu.
  Do not change Fish Africa's content (marketing's request).
