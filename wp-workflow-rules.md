# AI Workflow Rules — Theme Integration

- **Phase 0**: Infrastructure & WordPress Core Provisioning (Server setup, WP-CLI installation, Database setup, and Web Server routing for spega-wonogiri.onigirispace.web.id).


## 1. Step-by-Step Execution Model
To prevent context drift, code fragmentation, and hallucination, you must operate in a strictly incremental, phase-based manner. Do NOT attempt to output the entire codebase or multiple core templates in a single response turn. Follow this progression:

- **Phase 1**: Core Theme Initialization & Assets Enqueueing.
- **Phase 2**: Custom Post Types (CPTs) & Custom Taxonomies Registration.
- **Phase 3**: PHP-Based Automated ACF Registration.
- **Phase 4**: Structural Splitting (Global Header & Footer templates).
- **Phase 5**: Page Template Conversions (Executed one standalone template file per turn).
- **Phase 6**: PPDB Endpoint Infrastructure & Form Javascript Binding.

## 2. Operational Behavior
- **Maintain Styling Integrity**: When refactoring static HTML mockups into PHP files, preserve the original Tailwind utility classes exactly as they are written.
- **State Maintenance**: You are required to update `wp-progress-tracker.md` upon the successful completion of each task block.
- **Dummy Data Provisioning**: If database posts are required to test complex WordPress loops, write an automated PHP utility script or WP-CLI sequence to provision database mock data. Do not leave hardcoded dummy data inside production theme templates.
- **Infrastructure Execution**: For Phase 0, prioritize the use of `wp-cli` for downloading and configuring WordPress. Do not attempt to interact with web-based installation wizards. Output the exact bash commands you are executing.