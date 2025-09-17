# Bug Fixes for General Ledger.php

## Completed
- [x] Fixed API routing to handle .php extensions in endpoints
  - Modified api/v1/index.php to strip .php from endpoint names
  - This allows /api/v1/journal.php to route to endpoints/journal.php

## Pending
- [ ] Address Tailwind CSS CDN warning
  - Current: Using CDN in production (not recommended)
  - Option 1: Install Tailwind locally via npm
  - Option 2: Replace with local CSS file
  - Option 3: Ignore if functionality is not affected

## Testing
- [ ] Test journal entries fetch after routing fix
- [ ] Verify date_from and date_to parameters work correctly
- [ ] Check bypass_auth=1 functionality

## Notes
- The main 404 error on /api/v1/journal.php should now be resolved
- Journal endpoint supports GET with date_from, date_to, and bypass_auth parameters
- Tailwind warning is cosmetic and doesn't break functionality
