# Kontrola produkčnej databázy: polascin.net

Generované: 2026-12-30 21:37:01 CET  
Server: `MariaDB 11.4.x`  
Režim: read-only transakcia, iba `SELECT`/`SHOW`

Názov databázy a presná verzia servera sa do reportu zámerne nepíšu:
repozitár je verejný.

STATUS: OK
NALEZOV: 0

## Súhrn

Bez nálezov: schéma, migrácie, indexy, účty aj retencia sú v očakávanom stave.

## Tabuľky

| Tabuľka | Engine | Collation | Riadkov (presne) |
| --- | --- | --- | --- |
| `access_logs` | InnoDB | utf8mb4_unicode_ci | 149697 |
| `admin_audit_log` | InnoDB | utf8mb4_unicode_ci | 68 |
| `articles` | InnoDB | utf8mb4_unicode_ci | 950 |
| `contact_messages` | InnoDB | utf8mb4_unicode_ci | 27 |
| `content_blocks` | InnoDB | utf8mb4_unicode_ci | 5 |
| `form_rate_limit` | InnoDB | utf8mb4_unicode_ci | 4 |
| `newsletter_subscribers` | InnoDB | utf8mb4_unicode_ci | 0 |
| `schema_migrations` | InnoDB | utf8mb4_unicode_ci | 139 |
| `users` | InnoDB | utf8mb4_unicode_ci | 1 |

## Migrácie schémy

- ✅ `2026072801_security_indexes`: 2026-07-29 14:56:06
- ✅ `2026072901_multilingual_content`: 2026-07-29 14:56:06
- ✅ `2026072902_profile_copy`: 2026-07-29 17:45:44
- ✅ `2026091101_admin_password_rotation`: 2026-09-11 19:56:52
- ✅ `2026091701_glp1_steroid_food_noise_article`: 2026-09-17 17:48:41
- ✅ `2026091702_arenibus_ai_security_audit_article`: 2026-09-17 17:53:07
- ✅ `2026091703_via_practica_vld_algorithm_article`: 2026-09-17 17:55:43
- ✅ `2026091704_ai_model_freedom_article`: 2026-09-17 17:59:57
- ✅ `2026091705_article_cover_images`: 2026-09-17 18:18:16
- ✅ `2026091706_article_all_language_translations`: 2026-09-17 18:31:35
- ✅ `2026092001_ai_author_phishing_email_article`: 2026-09-20 15:33:14
- ✅ `2026092401_ai_receptionist_twelve_questions_article`: 2026-09-24 15:50:35
- ✅ `2026092402_cloudflare_disallow_ai_training_article`: 2026-09-24 16:25:47
- ✅ `2026092403_cloudflare_article_published_at_fix`: 2026-09-24 16:28:13
- ✅ `2026092404_secret_scanner_shell_history_article`: 2026-09-24 16:39:05
- ✅ `2026092405_arenibus_google_4177_tests_article`: 2026-09-24 16:42:53
- ✅ `2026092406_arenibus_article_published_at_fix`: 2026-09-24 16:46:20
- ✅ `2026092501_anonymize_blog_personal_names`: 2026-09-25 15:49:03
- ✅ `2026092502_ai_book_trailer_scam_article`: 2026-09-25 15:55:49
- ✅ `2026092503_atlas_agents_cold_email_article`: 2026-09-25 16:07:28
- ✅ `2026092504_awai_two_page_story_article`: 2026-09-25 16:56:58
- ✅ `2026092505_awai_figel_wording`: 2026-09-25 18:40:58
- ✅ `2026092506_good_sceptic_probabilia_article`: 2026-09-25 19:13:20
- ✅ `2026100101_ceresare_kyjov_article`: 2026-10-01 07:12:56
- ✅ `2026100301_web_guard_own_ai_article`: 2026-10-03 05:10:49
- ✅ `2026100302_efficiency_refilled_article`: 2026-10-03 20:35:52
- ✅ `2026100303_incremental_hd_odds_ratio_article`: 2026-10-03 20:58:56
- ✅ `2026100304_pipeline_i_sign_article`: 2026-10-03 21:20:01
- ✅ `2026100305_three_unsolicited_offers_article`: 2026-10-03 21:21:04
- ✅ `2026100401_what_exists_sunday_article`: 2026-10-04 15:43:57
- ✅ `2026100402_experience_starting_point_article`: 2026-10-04 15:52:55
- ✅ `2026100801_human_skill_md_article`: 2026-10-08 06:37:06
- ✅ `2026100802_remove_blog_contact_ctas`: 2026-10-08 07:11:37
- ✅ `2026101001_blog_prose_pass`: 2026-10-10 21:46:33
- ✅ `2026101501_buy_for_bottleneck_article`: 2026-10-15 16:49:53
- ✅ `2026101502_death_cancellation_rule_article`: 2026-10-15 16:48:13
- ✅ `2026101503_right_number_wrong_currency_article`: 2026-10-15 16:52:21
- ✅ `2026101504_fewer_reports_not_less_work_article`: 2026-10-15 16:52:21
- ✅ `2026101505_largest_version_usefulness_article`: 2026-10-15 17:52:08
- ✅ `2026101506_curiosity_without_borrowed_authority_article`: 2026-10-15 17:54:47
- ✅ `2026101901_normal_results_missing_uacr_article`: 2026-10-19 18:00:44
- ✅ `2026102001_pneumococcal_ckd_eight_weeks_article`: 2026-10-20 12:17:11
- ✅ `2026102401_consent_two_conditions_article`: 2026-10-24 01:42:18
- ✅ `2026102501_names_are_not_reading_article`: 2026-10-25 12:10:52
- ✅ `2026102502_mercury_token_limit_article`: 2026-10-25 17:25:20
- ✅ `2026102503_same_death_three_acts_article`: 2026-10-25 17:55:15
- ✅ `2026102504_same_death_three_acts_title`: 2026-10-25 19:21:58
- ✅ `2026102601_mercury_claude_three_tasks_article`: 2026-10-26 20:44:12
- ✅ `2026102701_drop_manual_pii_backups`: 2026-10-27 07:30:06
- ✅ `2026102702_sanitizer_tags_refresh`: 2026-10-27 16:54:35
- ✅ `2026102703_cheaper_token_higher_bill_article`: 2026-10-27 23:24:39
- ✅ `2026102704_cheaper_token_ramp_not_gartner`: 2026-10-27 23:24:39
- ✅ `2026102801_generated_is_not_delivered_article`: 2026-10-28 00:52:37
- ✅ `2026102803_checkout_before_diagnosis_article`: 2026-10-28 00:56:49
- ✅ `2026102804_right_answer_bad_reason_article`: 2026-10-28 00:56:49
- ✅ `2026102805_typesetting_package_not_print_article`: 2026-10-28 00:57:28
- ✅ `2026102901_month_of_verification_article`: 2026-10-29 19:43:00
- ✅ `2026102902_context_comes_in_batches_article`: 2026-10-29 19:51:24
- ✅ `2026102903_month_of_verification_closing`: 2026-10-29 19:53:20
- ✅ `2026103101_replace_dashes_in_articles`: 2026-10-31 05:23:30
- ✅ `2026110101_humanize_all_article_texts`: 2026-11-01 05:44:49
- ✅ `2026110102_who_owns_release_record_article`: 2026-11-01 08:44:21
- ✅ `2026110103_verify_target_before_verdict_article`: 2026-11-01 08:44:21
- ✅ `2026110104_release_record_ownership_polish`: 2026-11-01 08:48:02
- ✅ `2026110105_release_record_crosslink_mutation`: 2026-11-01 08:53:24
- ✅ `2026110106_smaller_quote_not_discount_article`: 2026-11-01 08:57:16
- ✅ `2026110107_recommendation_is_not_permission_article`: 2026-11-01 08:57:16
- ✅ `2026110108_anonymize_third_party_article_details`: 2026-11-01 09:05:44
- ✅ `2026110109_what_after_congress_better_for_patient_article`: 2026-11-01 11:00:48
- ✅ `2026110110_congress_program_polish`: 2026-11-01 11:08:32
- ✅ `2026110501_totp_2fa_support`: 2026-11-05 11:31:13
- ✅ `2026110601_low_sodium_salt_kidney_article`: 2026-11-06 19:37:37
- ✅ `2026110801_congress_2026_tailored_care_article`: 2026-11-08 15:54:50
- ✅ `2026110802_congress_2026_opening_refresh`: 2026-11-08 16:10:09
- ✅ `2026110803_missed_dialysis_outreach_article`: 2026-11-08 17:42:31
- ✅ `2026110804_ckd_stages_explained_article`: 2026-11-08 17:42:31
- ✅ `2026110805_missed_dialysis_howto_polish`: 2026-11-08 18:06:04
- ✅ `2026111001_ai_medical_learning_article`: 2026-11-10 03:39:21
- ✅ `2026111002_ai_medical_learning_polish`: 2026-11-10 03:39:21
- ✅ `2026111401_growth_worsens_access_article`: 2026-11-14 09:56:31
- ✅ `2026111402_growth_worsens_access_polish`: 2026-11-14 09:59:14
- ✅ `2026111403_growth_worsens_access_fictional_frame`: 2026-11-14 11:10:03
- ✅ `2026111404_who_audits_investigator_article`: 2026-11-14 11:24:37
- ✅ `2026111405_portable_intent_local_permissions_article`: 2026-11-14 11:24:37
- ✅ `2026111406_portable_intent_local_permissions_polish`: 2026-11-14 11:27:14
- ✅ `2026111407_anomaly_not_introspection_article`: 2026-11-14 11:57:13
- ✅ `2026111408_anomaly_not_introspection_polish`: 2026-11-14 12:02:17
- ✅ `2026111409_no_shown_difference_not_equality_article`: 2026-11-14 13:27:17
- ✅ `2026111410_two_valid_edits_silent_loss_article`: 2026-11-14 13:27:17
- ✅ `2026111411_two_valid_edits_silent_loss_polish`: 2026-11-14 13:31:34
- ✅ `2026111412_student_needs_ai_exam_article`: 2026-11-14 13:37:13
- ✅ `2026111413_student_needs_ai_exam_polish`: 2026-11-14 13:37:13
- ✅ `2026111414_signature_not_yet_launch_article`: 2026-11-14 13:38:46
- ✅ `2026111701_most_useful_ai_drew_map_article`: 2026-11-17 07:27:04
- ✅ `2026112101_health_promise_article`: 2026-11-21 23:20:08
- ✅ `2026112102_stage_before_switch_article`: 2026-11-21 23:20:08
- ✅ `2026112103_privacy_inference_article`: 2026-11-21 23:20:08
- ✅ `2026112104_minutes_novel_article`: 2026-11-21 23:20:08
- ✅ `2026112105_minutes_novel_polish`: 2026-11-21 23:32:18
- ✅ `2026112106_four_essays_language_privacy_refresh`: 2026-11-21 23:40:47
- ✅ `2026112107_deployment_essay_alt_refresh`: 2026-11-21 23:40:47
- ✅ `2026112801_memory_metabolism_article`: 2026-11-28 10:00:00
- ✅ `2026112802_clause_is_not_proof_article`: 2026-11-28 11:17:54
- ✅ `2026112803_biotin_before_blood_draw_article`: 2026-11-28 12:49:14
- ✅ `2026112804_devs_is_deus_article`: 2026-11-28 14:19:16
- ✅ `2026112805_prompt_is_not_a_vault_article`: 2026-11-28 17:40:27
- ✅ `2026112901_uncertainty_kierkegaard_article`: 2026-11-29 01:21:48
- ✅ `2026120501_patient_instructions_article`: 2026-12-05 21:21:42
- ✅ `2026120502_preliminary_results_article`: 2026-12-05 21:34:21
- ✅ `2026120503_lab_import_article`: 2026-12-05 21:34:21
- ✅ `2026120504_print_proof_article`: 2026-12-05 21:34:21
- ✅ `2026120505_piano_roll_article`: 2026-12-05 21:39:19
- ✅ `2026120506_piano_roll_ending`: 2026-12-05 22:01:31
- ✅ `2026120507_three_essays_revision`: 2026-12-05 22:09:28
- ✅ `2026121001_home_hd_access_article`: 2026-12-10 12:25:31
- ✅ `2026121002_deploy_commit_snapshot_article`: 2026-12-10 12:25:31
- ✅ `2026121003_deposit_receipt_milestone_article`: 2026-12-10 12:25:31
- ✅ `2026121004_three_essays_polish`: 2026-12-10 12:38:59
- ✅ `2026121201_kierkegaard_stillness_article`: 2026-12-12 19:17:17
- ✅ `2026121202_mach_question_mark_article`: 2026-12-12 19:43:13
- ✅ `2026121203_genetic_consent_article`: 2026-12-12 20:14:43
- ✅ `2026121204_last_visit_article`: 2026-12-12 21:48:55
- ✅ `2026121501_ai_history_article`: 2026-12-15 13:13:24
- ✅ `2026121601_referral_article`: 2026-12-16 15:31:19
- ✅ `2026121602_frames_article`: 2026-12-16 15:31:19
- ✅ `2026121603_edition_article`: 2026-12-16 15:31:19
- ✅ `2026122001_riveted_body_article`: 2026-12-20 14:15:11
- ✅ `2026122002_moral_certainty_article`: 2026-12-20 14:15:11
- ✅ `2026122003_riveted_body_text_refresh`: 2026-12-20 14:25:24
- ✅ `2026122004_moral_certainty_text_refresh`: 2026-12-20 14:31:35
- ✅ `2026122101_ai_feedback_education_article`: 2026-12-21 19:56:42
- ✅ `2026122102_ai_feedback_education_text_refresh`: 2026-12-21 20:12:31
- ✅ `2026122301_permission_article`: 2026-12-23 13:46:39
- ✅ `2026122302_third_try_article`: 2026-12-23 13:46:39
- ✅ `2026122303_withdrawn_number_article`: 2026-12-23 13:46:39
- ✅ `2026122304_remorse_repair_article`: 2026-12-23 13:46:39
- ✅ `2026122305_third_try_text_refresh`: 2026-12-23 13:49:33
- ✅ `2026122901_ai_resistance_education_article`: 2026-12-29 11:50:33
- ✅ `2026122902_ai_resistance_education_text_refresh`: 2026-12-29 11:53:26

## Indexy strážené migráciou

- ✅ `form_rate_limit.idx_action_last_attempt`
- ✅ `newsletter_subscribers.idx_confirm_token`
- ✅ `newsletter_subscribers.idx_unsubscribe_token`

## Prístupové účty

- Aktívnych administrátorov: **1**
- Deaktivovaných administrátorov: 0
- Neadministrátorských účtov: 0

## Obsah a jazyky

- Publikovaných článkov: 950
- Články podľa jazyka:
  - `cs`: 95
  - `de`: 95
  - `en`: 95
  - `es`: 95
  - `fr`: 95
  - `hu`: 95
  - `it`: 95
  - `pl`: 95
  - `sk`: 95
  - `uk`: 95
- Obsahové bloky podľa jazyka:
  - `sk`: 5

## Retencia osobných údajov

Nastavená retencia access logov: **90 dní** (`ACCESS_LOG_RETENTION_DAYS`).
Kontaktné správy: **180 dní**; nepotvrdený newsletter: **72 hodín**; administrátorský audit: **365 dní**.

| Tabuľka | Riadkov | Najstarší záznam | Vek (dní) |
| --- | --- | --- | --- |
| `access_logs` | 149697 | 2026-10-01 21:18:53 | 90 |
| `contact_messages` | 27 | 2026-11-15 17:54:14 | 45 |
| `newsletter_subscribers` | 0 | - | - |
| `admin_audit_log` | 68 | 2026-09-11 19:22:06 | 110 |
| `form_rate_limit` | 4 | 2026-12-29 16:51:16 | 1 |

Kontaktné správy: **0** vybavených, **27** nevybavených
(z toho **6** nevybavených dlhšie ako 30 dní, **0** správ prekročilo retenčnú lehotu 180 dní).

