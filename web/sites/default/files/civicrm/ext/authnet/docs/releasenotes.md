## Information

Releases use the following numbering system:
**{major}.{minor}.{incremental}**

* major: Major refactoring or rewrite - make sure you read and test very carefully!
* minor: Breaking change in some circumstances, or a new feature. Read carefully and make sure you understand the impact of the change.
* incremental: A "safe" change / improvement. Should *always* be safe to upgrade.

* **[BC]**: Items marked with [BC] indicate a breaking change that will require updates to your code if you are using that code in your extension.

## 2.11.1 (2026-11-20)

* [#44](https://lab.civicrm.org/extensions/authnet/-/issues/44) Fix Accept.js on contribution and event pages: billing address fields were missing, so Authorize.net rejected payments with "Bill To Address is required" (regression in 2.11.0).

## 2.11.0 (2026-11-18)

**Requires CiviCRM 6.19 and Payment Shared (MJWShared) 1.8.0.**

* [!45](https://lab.civicrm.org/extensions/authnet/-/merge_requests/45) Support FormBuilder (Afform) checkout for Accept.js and Credit Card payment processors.
* [!51](https://lab.civicrm.org/extensions/authnet/-/merge_requests/51) Don't show "Authorize.net" in the billing block legend.
* [!52](https://lab.civicrm.org/extensions/authnet/-/merge_requests/52) Fix fatal error when accepted credit card types are already decoded.
* [!55](https://lab.civicrm.org/extensions/authnet/-/merge_requests/55) Fix the upgrade link in the Payment Shared version check.
* [!50](https://lab.civicrm.org/extensions/authnet/-/merge_requests/50), [!54](https://lab.civicrm.org/extensions/authnet/-/merge_requests/54) Code cleanup and shared CI (coding standards, security and legacy scans).

## 2.10.0 (2026-07-20)
**Breaking change: If you use Accept.js make sure you update the Payment Processor details.**

For Acccept.js both a webhook "Signature" and a "Public Client Key" is required.
Previously the "Public Client Key" was entered in the "Signature" field but now it is a separate field.
So you need to update the "Signature" and "Public Client Key" in the payment processor configuration.
No changes are required for Credit Card or eCheck/ACH payment processors.

* [BC] Update login parameters for Accept.js.

## 2.9.4 (2026-06-26)

* [!48](https://lab.civicrm.org/extensions/authnet/-/merge_requests/48) Fix implicit nullable parameter.

## 2.9.3 (2026-06-02)

* [!47](https://lab.civicrm.org/extensions/authnet/-/merge_requests/47) Send date in refund parameters.

## 2.9.2 (2026-04-13)

* Fix accepted_credit_cards when there are no cards selected.

## 2.9.1 (2026-04-03)

* Fix undefined array key.

## 2.9.0 (2026-04-02)

* [!39](https://lab.civicrm.org/extensions/authnet/-/merge_requests/39) Handle scenario when approved from fraud filter but transaction fails.
* [!40](https://lab.civicrm.org/extensions/authnet/-/merge_requests/40) Support ContributionLog for failed payments.
* [!42](https://lab.civicrm.org/extensions/authnet/-/merge_requests/42) Only offer enabled credit card types.

## 2.8.1 (2025-12-05)

* Fix resources now we've removed assetbuilder support from MJWShared.

## 2.8.0 (2025-12-04)

**Requires Payment Shared (MJWShared) 1.5.0.**

* [!37](https://lab.civicrm.org/extensions/authnet/-/merge_requests/37) Adding utilities to assist with retrying notifications.
* [!38](https://lab.civicrm.org/extensions/authnet/-/merge_requests/38) Replace reference to deprecated exception class.

## 2.7.0 (2025-07-31)

* [!33](https://lab.civicrm.org/extensions/authnet/-/merge_requests/33) Updated authorizenet/authorizenet from 2.0.2 to 2.0.4 which elminates a number of erros on PHP 8+.
* [!33](https://lab.civicrm.org/extensions/authnet/-/merge_requests/33) Logger is a dynamic property and as such now creates debug notices, added flag to allow dynamic properties.
* [!34](https://lab.civicrm.org/extensions/authnet/-/merge_requests/34) Fix refund webhook processing.

## 2.6.1 (2025-02-26)

*  [!30](https://lab.civicrm.org/extensions/authnet/-/merge_requests/27) Fix processQueuedWebhookEvent fatal error for recurring payments.

## 2.6 (2024-07-15)

* [!27](https://lab.civicrm.org/extensions/authnet/-/merge_requests/27) Implement support for Refunds.
* [!29](https://lab.civicrm.org/extensions/authnet/-/merge_requests/29) Try to prevent people entering their name as the signature key.
* Fix [#34](https://lab.civicrm.org/extensions/authnet/-/issues/34) - Remove dupe check.
* Fix some IPN processing issues and improve messages recorded when processing them.
* Use generic logger class and replace deprecated CiviCRM_API3_Exception.

## 2.5.4 (2023-12-07)
**If you upgraded to 2.5.3 you may need to manually fix records in `civicrm_managed`**

* Fix [#33](https://lab.civicrm.org/extensions/authnet/-/issues/33) Upgrade Error: Could not delete payment processor type

## 2.5.3 (2023-11-21)
**DO NOT USE. This has a problem with Managed Entities (see https://lab.civicrm.org/extensions/authnet/-/issues/33)**

* Fix [#27](https://lab.civicrm.org/extensions/authnet/-/issues/27) set country if not set.
* [!26](https://lab.civicrm.org/extensions/authnet/-/merge_requests/26) don't allow submitting strings longer than Auth.net API will accept.

## Release 2.5.2 (2022-11-04)

* Fix [!23](https://lab.civicrm.org/extensions/authnet/-/merge_requests/23) Don't crash when receiving events from retail mobile app.
* Fix [#29](https://lab.civicrm.org/extensions/authnet/-/issues/29) Allow submitting from backend without cvv.

## Release 2.5.1 (2022-08-19)
**Require PaymentShared (mjwshared) 1.2.8**

## Release 2.5 (2022-08-19)

* Refactor webhook processing to use queue.
* Fix create webhook for Accept.js.
* Fix [#26](https://lab.civicrm.org/extensions/authnet/-/issues/26) Missing dataDescriptor with accept.js when using confirmation page.
* Fix [#27](https://lab.civicrm.org/extensions/authnet/-/issues/27) setting customer address.
* Fix setting `payment_status` when returning from `doPayment()`.
* Fix [!22](https://lab.civicrm.org/extensions/authnet/-/merge_requests/22) Handle recurring installments = 0 (for Drupal webform_civicrm).
* Use UTC time for payment when received via webhook.

## Release 2.4.3
**Require PaymentShared (mjwshared) 1.2.3**

## Release 2.4.2

* [!21](https://lab.civicrm.org/extensions/authnet/-/merge_requests/21) - Declined contributions should have status of Pending, not Completed.

## Release 2.4.1

* Fix [#24](https://lab.civicrm.org/extensions/authnet/-/issues/24) refund handling.
* Catch exceptions thrown by repeatTransaction (improves reliability and feedback when processing webhooks).

## Release 2.4
**This release adds support for *Accept.js* - the Javascript/token-based payment API which simplifies
PCI compliance and offers both Card + ACH payments via the same processor**

* Implement support for [Accept.js](https://developer.authorize.net/api/reference/features/acceptjs.html)
* Drop support for CiviCRM < 5.35.
* **Require PaymentShared (mjwshared) 1.1.**
* Cleanup system checks
* Update AuthorizeNet libraries:

        "stymiee/authnetjson": 4.1.1 => 4.1.4
        "authorizenet/authorizenet": 2.0.0 => 2.0.2

* Fix [#17](https://lab.civicrm.org/extensions/authnet/-/issues/17) Allow to skip webhook checks for test processor - enter `AUTHNETECHECK_SKIP_WEBHOOK_CHECKS` in the _API Login ID_ field.
* Fix [#18](https://lab.civicrm.org/extensions/authnet/-/issues/18) Not able to modify Recurring Transactions for contacts with multiple subscriptions, whether active or inactive.
* Fix [#22](https://lab.civicrm.org/extensions/authnet/-/issues/22) Unable to update recurring amount and number of installments.
* Fix [#23](https://lab.civicrm.org/extensions/authnet/-/issues/23) Error 400 sent in response to webhook event net.authorize.customer.subscription.cancelled.

## Release 2.3
**Requires PaymentShared (mjwshared) 1.0**

* Update IPN processing for compatibility with PaymentShared 1.0.
* Regenerate civix for PHP7.4 compatibility.

## Release 2.2.4

* Fix [!11](https://lab.civicrm.org/extensions/authnet/-/merge_requests/11) payments held by fraud detection suite then approved.

## Release 2.2.3

* Regenerate autogenerated code for compatibility with PHP 7.4.
* Fix typo in log message.

## Release 2.2.2
**Requires mjwshared (Payment Shared) 0.9.9**

* Fix [!10](https://lab.civicrm.org/extensions/authnet/-/merge_requests/10) - Only create webhooks on production.
Implement the same workflow used by Stripe to provide a system
check and a button/form to update the webhooks instead of doing it automatically every time.
* Check which processor should be handling IPN notifications when both CreditCard and eCheck payment processors are configured in CiviCRM.
This should resolve issues with "Contribution already completed" being recorded in the CiviCRM logs.
* Return 200 OK and log instead of 400 bad request on webhooks when subscription does not
exist in CiviCRM so Authorize.net doesn't disable the webhook.

## Release 2.2.1

* Fix [#14](https://lab.civicrm.org/extensions/authnet/-/issues/14) Set customer IP address for transaction.

## Release 2.2
**Requires mjwshared (Payment Shared) 0.9.4**

* Fix [#10](https://lab.civicrm.org/extensions/authnet/-/issues/10): Multiple fixes to contribution/transaction matching and repeat transactions.
* Update mjwshared requirement to 0.9.4.
* Implement new method for retrying IPN notifications using Mjwpayment.notificationretry.
* Handle (ignore) silentpost notifications (log that one was received) and clarify in docs.
* Update authnetjson library to 4.1.1.
* Fix [!6](https://lab.civicrm.org/extensions/authnet/-/merge_requests/6): Don't check webhooks if 'API Login ID' (user_name) is empty.
* Fix [#8](https://lab.civicrm.org/extensions/authnet/-/issues/8): Don't set recurring contribution status when creating initial payment - let CiviCRM handle it.
* Fix [#12](https://lab.civicrm.org/extensions/authnet/-/issues/12): one-off payments not completed.
* Fix issues with subsequent recurring payments.
* Fix missing class on cancelSubscription exception.
* If we receive `net.authorize.payment.authcapture.created` IPN and we have already recorded the payment
(matches on transaction ID) then ignore and tell Authorize.Net that we handled it successfully (prevents crashes in the CiviCRM logs and webhooks being deactivated by Authorize.Net).
* Set cancel_date/cancel_reason for failed contribution. Don't update receive_date.

## Release 2.1.2

* System Checks: Add payment processor title for API key errors
* Multiple IPN fixes:
  * Fix handling of incoming net.authorize.payment.authcapture.created event
  * Log error if webhook is not valid
  * Fix retrieving eventType for webhooks
  * Fix params to IPN
  * getallheaders() only exists on apache

## Release 2.1.1

* Update the way we cancel recur to match stripe etc and be compatible with more recent versions of CiviCRM
* Fix [#5](https://lab.civicrm.org/extensions/authnet/-/issues/5) remove class reference to smartdebit

## Release 2.1

* Require MJWShared extension (version 0.8) - https://lab.civicrm.org/extensions/mjwshared.
* Update for compatibility with CiviCRM 5.24 and \Civi\Payment\PropertyBag.

## Release 2.0.1
* Don't overwrite system messages when performing webhook checks.

## Release 2.0
Implemented Authorize.net Credit Card processor.  This replaces the CiviCRM Core "Authorize.net" processor.

* Implement automatic configuration of webhooks using https://github.com/stymiee/authnetjson.

## Release 1.3
Rewritten by MJW Consulting to work with more recent versions of CiviCRM (5.x).  Funded by https://greenleafadvancement.com

* Implement Authorize.net echeck.net using the [Authorize.Net PHP SDK](https://github.com/AuthorizeNet/sdk-php)
* Implement Cancel/Update Subscription via CiviCRM backend.
* Implement "Submit live payment" via CiviCRM backend.
