Changelog
=========

2.7.0 (Unreleased)
------------------
- Enh: The acceptance tests find the ⋮ button of posts and comments by its new markup (humhub/humhub#9027)
- Enh: The page editor keeps a draft backup of the unsaved text, restored after a reload or a click away (humhub/humhub@06772b7ff4)
- Fix: The search field and the editor's title and topics fields have a name for screen readers
- Enh: Cards instead of Bootstrap 3 panels, sizes in rem and the text styles of the core 1.20 (humhub/humhub#8777)
- Fix: The visibility icon of a page takes the muted text colour, the lines of the page tree the border colour (humhub/humhub#8752)
- Fix: The actions dropdown button of a wiki page has an accessible name (humhub/humhub#8721)
- Enh: The accent colour as text takes the readable shade of the core (humhub/humhub#8715)
- Enh: Dark mode: hard-coded greys and light backgrounds became colour tokens of the core (humhub/humhub#8710)
- Enh: Colour tokens of the core 1.20 instead of the deprecated ones (humhub/humhub#8707)
- Enh: Compatibility with the core picker that replaces Select2 (humhub/humhub#8677)
- Enh: Drop the separators between the Comment and Like links, the core action row spaces them (humhub/humhub#8681)
- Enh: Menu, icon and form widgets of the core namespaces instead of the deprecated `ui` module classes
- Enh: Tabler icons instead of Font Awesome in PHP, JS, SCSS and tests, the folding of the page tree works with them
- Fix: The page menu used the removed `MoveContentLink::preventRender()`, the "Edit Page" entry is a `MenuLink` now
- Enh: The edit activity is sent by `WikiPageEditedActivity::send()` instead of the deprecated `ActivityManager::dispatch()`
- Fix: Space subscribers mentioned in a new Wiki page receive one notification for the mention
- Fix: Update acceptance test selectors for compatibility with Symfony CSS Selector 7.4.26

2.6.5 (November 6, 2026)
------------------------
- Fix #451: Topics selected on a wiki page were dropped on save for users without the "Add Topics" permission

2.6.4 (October 26, 2026)
------------------------
- Fix: Use own "Read more" translation instead of the `UiModule.base` category removed in HumHub 1.20
- Fix: Page index uses the available width for long headings and aligns wrapped lines

2.6.3 (October 13, 2026)
------------------------
- Fix #443: PHP 8.5 deprecation "Using null as an array offset" on the wiki page list
- Fix: Refined page sorting
- Fix: Refined revision API handling

2.6.2 (September 8, 2026)
-------------------------
- Fix #436: Subpages box width on small screens (from 2.5.12)
- Enh: Automated code refactoring using Rector (from 2.5.13)

2.6.1 (July 8, 2026)
--------------------
- Enh #431: Add aria-label attribute for icon-only buttons

2.6.0 (June 5, 2026)
---------------------
- Enh #410: Update for HumHub 1.19

2.5.13 (Unreleased)
-------------------
- Enh: Automated code refactoring for HumHub 1.18.1 using Rector
- Fix: Refined page sorting
- Fix: Refined revision API handling

2.5.12 (August 4, 2026)
-----------------------
- Fix #436: Fix subpages box width on small screens

2.5.11 (July 8, 2026)
---------------------
- Enh #432: Add State badge to wiki page header

2.5.10 (May 18, 2026)
---------------------
- Fix #428: Improve Table of Contents style after aligned images

2.5.9 (May 2, 2026)
-------------------
- Fix #427: Add hidden filter to topic badges

2.5.8 (March 6, 2026)
----------------------
- Fix #425: Fix missing translations

2.5.7 (March 4, 2026)
----------------------
- Fix #423: Fix button icon

2.5.6 (Februrary 26, 2025)
--------------------------
- Fix #421: Labels encoding (see [migration guide](https://github.com/humhub/humhub/blob/master/MIGRATE-DEV.md#version-1181))

2.5.5 (February 13, 2026)
-----------------------
- Fix #404: `.row` HTML elements without `.container` overflow
- Fix: Wiki width on large screens
- Fix #405: Various styling fixes since migration to Bootstrap 5
- Fix #418: Fix Wiki Page Index on Smaller Screens

2.5.4 (December 12, 2025)
-------------------------
- Fix #330: Update module resources path
- Fix #390: Improved Module Test GitHub Actions
- Fix #391: Fix embedded videos after confirming consent
- Fix #393: The "delayed loading" of the wiki Move article tree icon is missing
- Fix #394: Implemented `module-coding-standards`
- Fix #397: Fix null params for PHP 8.4
- Enh #399: Convert swagger docs to OpenAPI 3.0
- Fix #402: Search Bar submit button border and shadow

2.5.3 (August 25, 2025)
-----------------------
- Enh #376: Migration to Bootstrap 5 for HumHub 1.18

2.4.0 (July 11, 2025)
---------------------
- Enh #380: Use content ID in the "Custom Pages" extension

2.3.9 (June 30, 2025)
---------------------
- Enh #378: Extension for module "Custom Pages"

2.3.8 (May 13, 2025)
--------------------
- Fix #374: Make activity "Wiki page edited" configurable

2.3.7 (February 12, 2025)
-------------------------
- Enh #358: Replaced the `fa-file-word-o` icon with the `fa-book` icon
- Fix #361: Fix wiki link added by RichText editor
- Fix #367: Fix wall entry controls style
- Enh #365: Update edit page layout

2.3.6 (October 4, 2024)
-----------------------
- Fix #348: Collect user data for Legal module
- Fix #352: Fix "Move content" menu item visibility for anonymous user
- Fix #355: Optimize sidebar for big data

2.3.5 (August 7, 2024)
----------------------
- Fix #344: Fix searching from other content containers
- Fix #345: Move child pages to the top level after deleting a parent page

2.3.4 (July 30, 2024)
---------------------
- Fix #341: Controller not found if the Wiki title contains a slash and URL title param cleanup

2.3.3 (June 28, 2024)
---------------------
- Enh #336: Display page visibility icon
- Enh #333: Added config option `Hide Navigation Entry`
- Fix #337: Change search input color
- Enh #338: Use PHP CS Fixer

2.3.2 (June 25, 2024)
---------------------
- Enh #322: Use content searching

2.3.1 (May 21, 2024)
---------------------
- Fix #328: Type error when viewing a pending delete page
- Fix #329: Old URLs don't work since version 2.3.0

2.3.0 (April 22, 2024)
---------------------
- Enh #256: Allow Wiki pages with the same name
- Enh #256: Allow more special characters in page titles

2.2.0 (April 4, 2024)
---------------------
- Fix #325: Update to new search indexing

2.1.1 (April 1, 2024)
---------------------
- Enh #318: Add menu item "Move content" on wiki view page
- Fix #321: Allow saving Wiki pages from the console
- Enh #319: Add H3 titles to the Table Of Contents (TOC)

2.1.0 (March 14, 2024)
----------------------
- Enh #286: Remove option "disabled" from Wiki Page Picker
- Enh #299: Use the custom module name in the overview page, page title and sidebar
- Fix #316: History page crashes if an author of a revision was deleted
- Fix #317: Space configuration checks permissions insufficiently

2.0.3 (November 28, 2023)
-------------------------
- Enh #302: Fix undefined updater

2.0.2 (November 20, 2023)
-------------------------
- Enh #291: Tests for `next` version
- Fix #294: Fix reverting of old page version
- Fix #295: Fix visibility of the method `Controller::getAccessRules()`
- Enh #298: Allow hide wiki page in stream

2.0.1 (September 19, 2023)
--------------------------
- Fix #287: Force home icon to big size when no crumbs

2.0.0-beta.3 (August 11, 2023)
------------------------------
- Enh #270: Rename soft deleted wiki page automatically on creating new page with same name
- Enh #277: Fix visibility of "Delete" link on wall entry
- Fix #274: Fix left indent of sub-pages on default theme
- Enh #278: Update font-size for categories and last edited page
- Enh #279: Improve text of wiki wall stream entry
- Fix #281: Disable "Parent Page" when user has no permission to edit it

2.0.0-beta.1 (July 28, 2023)
----------------------------
- Enh #249: Redesign
- Enh #269: Fix permission to edit wiki page from stream
- Fix #272: Don't use the deprecated rich text param `maxLength`

1.9.0 (May 1, 2023)
-------------------
- Enh #258: Fix creating of page with same title used for soft deleted page

1.9.0-beta.1 (November 7, 2022)
-------------------------------
- Enh #244: Implemented new HumHub v1.13 Content Form Support

1.8.0  (November 7, 2022)
-------------------------
- Enh #241: Remove deprecated checkbox "regular" style
- Fix #216: Hide space name on print version
- Enh #236: Allow update content topics
- Enh #244: Menu for create a Wiki Page from wall stream

1.7.0  (January 27, 2022)
-------------------------
- Enh #163: Allow to create new page from wiki link
- Enh #5151: ContentContainer scoped URL Rules
- Enh #140: Use widget ContentVisibiltySelect
- Enh #226: Fix overlay after adding a wiki link
- Fix #230: Missing translation for compare button

1.6.2  (November 29, 2021)
--------------------------
- Fix #220: Force a space between 'last updated' and date on wiki header
- Fix #218: Category Label being double-html-encoded
- Fix #224: Fix sorting in sub-categories

1.6.1  (October 27, 2021)
-------------------------
- Enh #207: Hide footer from print version
- Fix #215: Fix category hierarchy selector

1.6.0  (October 5, 2021)
------------------------
- Enh: Moved advanced page options into extra section
- Enh: Compiled multiple translation messages into single `base` file
- Fix #177: CLI error when no REST module is installed
- Enh #148: Store folding state for categories per user
- Enh #180: Option to add wiki pages to Space/Profile menu
- Enh #62: Add print version
- Enh #22: Diff view for Wiki page changes
- Enh #138: Add "Save" action to sidebar navigation
- Enh #9: Add activities for edited Wiki pages
- Enh #140: More category hierarchy levels
- Enh #113: Overwrite warning in case of parallel editing
- Enh #113: Improve parallel editing
- Enh #5274: Deprecate CompatModuleManager
- Fix #201: Link color for "Comment" & "Like" from custom theme
- Fix #206: Fix back to edit page after not confirmed overwrite
- Fix #205: Fix category selector
- Fix #204: Fix comparing of currently editing wiki page

1.5.3  (April 16, 2021)
----------------------
- Fix #171: Fix wiki stream entry markup

1.5.2  (April 8, 2021)
----------------------
- Fix #221: Fix call of console commands when REST API module doesn't exist

1.5.1 (April 1, 2021)
---------------------
- Fix #157: Misaligned display with many topic
- Enh #157: Improved wiki page styles
- Enh: Support RESTful API module
- Enh #4751: Hide separator between content links

1.5.0 (February 4, 2021)
------------------------
- Chg: Migrated to 1.8 Richtext API
- Chg: Changed HumHub min version to 1.8

1.4.3 (February 2, 2021)
------------------------
- Enh #153: Confirm on leave unsaved form

1.4.2 (December 8, 2020)
------------------------
- Fix: Richtext overflow issue in wall entry

1.4.1 (November 6, 2020)
------------------------
- Fix #134: Wiki fixed menu cut if menu higher than window
- Fix: Double escaping of anchors
- Chg: Split js modules into multiple files
- Chg: Added grunt build
- Enh: Use of minified assets
- Fix: Search index update may throw error

1.4.0 (November 2, 2020)
------------------------
- Enh #139: Wall Stream Layout Migration for HumHub 1.7+

1.3.15 (Octrober, 30, 2020)
--------------------------
- Fix #132: "Is public" option is not translatable
- Fix: EditPages permission allows user to delete wiki in stream

1.3.14 - (August 05, 2020)
--------------------------
- Fix #135: Legacy `file-guid` urls not working

1.3.13 - (April 14, 2020)
--------------------------
- Fix: Wrong message category name (@funkycram)
- Fix: Incorrect Permission class usage (@funkycram)

1.3.12 - (April 06, 2020)
--------------------------
- Enh: Added module label configuration - gives possibility to have a module name different for each space (FunkycraM)
- Chg: Added 1.5 defer compatibility

1.3.11 - March 31, 2020
------------------------
- Chg: Updated HumHub min version to 1.3.12
- Fix: Calendar permissions displayed on container without wiki module installed (https://github.com/humhub/humhub/issues/3828)
- Enh: Improved event handler exception handling

1.3.10 - October 29, 2019
------------------------
- Fix #103: Error when editing wiki for users without add topic permission

1.3.9 - October 16, 2019
------------------------
- Fix: Removed legacy content usage
- Enh: Added 1.4 security nonce support

1.3.8 - June 27, 2019
------------------------
- Enh: Updated translations
- Enh: Updated docs

1.3.7 - March 29, 2019
------------------------
- Fix: Better handle deleted users
- Enh: Updated translations

1.3.6 - February 25, 2019
------------------------
- Fix: no-pages view for user without edit permission show empty nav + create text
- Fix: Revert links not visible
- Fix: Faulty edit permission behaviour
- Chng: Removed ViewPages permission, in favor of new public/private settings
- Enh: Added edit wiki checkbox tooltips
- Enh: Smaller UI enhancements

1.3.5 - February 19, 2019
------------------------
- Enh: Allow wiki module usage on profile level
- Enh: Added visibility settings on Wiki page level

1.3.4 - November 27, 2018
------------------------
- Fix: Hide permissions for space guest role

1.3.3 - November 16, 2018
------------------------
- Fix: Empty link parsing throws error

1.3.2 - October 15, 2018
------------------------
- Fix: Mobile view drag/drop

1.3.1 - October 05, 2018
------------------------
- Fix: IE11 compatibility issue

1.3.0 - September 17, 2018
------------------------
- Chng: Major refactoring
- Enh: Use of wiki anchors
- Chng: Use of URL Helper class
- Enh: Use of new richtext
- Enh: Added fixed nav behaviour
- Enh: Added wiki index to nav
- Enh: Added drag/drop in wiki overview
- Enh: Added edit link to wall-entry context menu
- Enh: Added changed at information to page view
- Enh: Added topic support
- Enh: Added move content support
- Chng: Min Version 1.3.2
- Enh: Added Wiki Anchor Link support

1.2.2 - August 23, 2018
------------------------
- Fix #82 Edit of category points to page edit

1.2.1 - August 23, 2018
------------------------
- Fix: Overview link broken, when home page is set
- Chg: Swap like and comment link order (Felli)

1.2.0 - August 07, 2018
------------------------
- Enh: Added categories
- Chg: Added page social controls (like, comments) into own widget
- Fix: "Pages without category" issue (olekrisek)

1.1.10 - March 14, 2018
------------------------
- Enh: Added Page count configuration
