<?php
/**
 * Stripe Payments
 *
 * @package blesta
 * @subpackage blesta.language.el_gr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['StripePayments.!error.account_customer_mismatch'] = 'Αυτός ο τραπεζικός λογαριασμός δεν είναι συνδεδεμένος με τον λογαριασμό σας και δεν μπορεί να χρησιμοποιηθεί.';
$lang['StripePayments.!error.ach.invalid_account'] = 'Δεν ήταν δυνατή η εύρεση τραπεζικού λογαριασμού για αυτόν τον πελάτη.';
$lang['StripePayments.!error.ach.unverified'] = 'Δεν ήταν δυνατή η επαλήθευση του τραπεζικού λογαριασμού. Παρακαλούμε επιβεβαιώστε τα ποσά κατάθεσης και δοκιμάστε ξανά.';
$lang['StripePayments.!error.auth'] = 'Η πύλη δεν μπόρεσε να πραγματοποιήσει έλεγχο ταυτότητας.';
$lang['StripePayments.!error.bank_account_unverified'] = 'Πρέπει να επαληθεύσετε τον τραπεζικό σας λογαριασμό πριν τον χρησιμοποιήσετε για να πραγματοποιήσετε μια πληρωμή.';
$lang['StripePayments.!error.india_mandate_max_amount.format'] = 'Παρακαλώ εισάγετε ένα έγκυρο ποσό για τη μέγιστη επαναλαμβανόμενη χρέωση.';
$lang['StripePayments.!error.invalid_request_error'] = 'Η πύλη πληρωμών επέστρεψε σφάλμα κατά την επεξεργασία του αιτήματος.';
$lang['StripePayments.!error.oauth.account_check_failed'] = 'Δεν ήταν δυνατή η επαλήθευση του λογαριασμού στον οποίο ανήκουν τα κλειδιά API σας, οπότε δεν έγινε καμία αλλαγή. Παρακαλώ δοκιμάστε ξανά.';
$lang['StripePayments.!error.oauth.account_mismatch'] = 'Αυτός δεν είναι ο λογαριασμός Stripe που χρησιμοποιούν τα κλειδιά API σας, οπότε δεν έχει αλλάξει τίποτα. Για να μεταβείτε σε αυτόν, επιλέξτε «Χρήση διαφορετικού λογαριασμού».';
$lang['StripePayments.!error.oauth.convert_no_key'] = 'Δεν υπάρχουν κλειδιά API από τα οποία να γίνει η αλλαγή, οπότε δεν άλλαξε τίποτα. Χρησιμοποιήστε αντ’ αυτού τη λειτουργία «Σύνδεση με το Stripe».';
$lang['StripePayments.!error.oauth.extras_invalid'] = 'Το αίτημα δεν αναγνωρίστηκε. Ανανεώστε τη σελίδα και δοκιμάστε ξανά.';
$lang['StripePayments.!error.oauth.key_unrecognized'] = 'Αυτό το κλειδί δεν μπορεί να αντικατασταθεί, οπότε δεν άλλαξε τίποτα. Επιλέξτε «Χρήση διαφορετικού λογαριασμού» αντ’ αυτού.';
$lang['StripePayments.!error.oauth.keys_stored'] = 'Αυτή η πύλη χρησιμοποιεί κλειδιά API, οπότε δεν έχει αλλάξει τίποτα. Επιλέξτε «Μετάβαση στο Stripe Connect» ή «Χρήση διαφορετικού λογαριασμού».';
$lang['StripePayments.!error.oauth.mode_mismatch'] = 'Αυτή η εξουσιοδότηση δεν αντιστοιχεί στη λειτουργία των κλειδιών API σας (παραγωγής ή δοκιμής), οπότε δεν άλλαξε τίποτα.';
$lang['StripePayments.!error.payment_method_microdeposit_failed'] = 'Δεν καταφέραμε να στείλουμε την κατάθεση σε αυτόν τον τραπεζικό λογαριασμό. Παρακαλούμε ελέγξτε τα στοιχεία του λογαριασμού και δοκιμάστε ξανά.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_attempts_exceeded'] = 'Έχετε υπερβεί τον επιτρεπόμενο αριθμό προσπαθειών επαλήθευσης. Παρακαλούμε διαγράψτε αυτόν τον λογαριασμό πληρωμών και προσθέστε τον ξανά.';
$lang['StripePayments.!error.payment_method_microdeposit_verification_timeout'] = 'Αυτός ο τραπεζικός λογαριασμός δεν επαληθεύτηκε εντός του επιτρεπόμενου χρονικού διαστήματος. Παρακαλούμε διαγράψτε αυτόν τον λογαριασμό πληρωμών και προσθέστε τον ξανά.';
$lang['StripePayments.!error.publishable_key.empty'] = 'Παρακαλούμε εισάγετε ένα κλειδί που μπορεί να δημοσιευτεί.';
$lang['StripePayments.!error.secret_key.empty'] = 'Παρακαλώ εισάγετε ένα μυστικό κλειδί.';
$lang['StripePayments.!error.secret_key.valid'] = 'Δεν είναι δυνατή η σύνδεση με το API της Stripe χρησιμοποιώντας το συγκεκριμένο μυστικό κλειδί.';
$lang['StripePayments.!error.setup_intent_missing'] = 'Δεν ήταν δυνατή η επαλήθευση του τραπεζικού λογαριασμού. Παρακαλούμε διαγράψτε αυτόν τον λογαριασμό πληρωμών και προσθέστε τον ξανά.';
$lang['StripePayments.!error.verification_incomplete'] = 'Δεν ήταν δυνατή η επαλήθευση αυτού του τραπεζικού λογαριασμού. Παρακαλώ, ελέγξτε τα στοιχεία που εισαγάγατε και δοκιμάστε ξανά.';
$lang['StripePayments.ach_form.collect_button'] = 'Σύνδεση τραπεζικού λογαριασμού';
$lang['StripePayments.ach_form.collect_cancelled'] = 'Δεν έχει συνδεθεί κανένας τραπεζικός λογαριασμός. Παρακαλώ δοκιμάστε ξανά.';
$lang['StripePayments.ach_form.collect_notice'] = 'Συνδέστε τον τραπεζικό σας λογαριασμό για να εξουσιοδοτήσετε τις πληρωμές. Μπορείτε να συνδεθείτε στον τραπεζικό σας λογαριασμό για άμεση σύνδεση ή να εισαγάγετε χειροκίνητα τον αριθμό λογαριασμού και τον κωδικό τράπεζας.';
$lang['StripePayments.ach_form.collect_requirements'] = 'Εισάγετε το όνομά σας και τη διεύθυνση χρέωσης παραπάνω για να συνδέσετε έναν τραπεζικό λογαριασμό.';
$lang['StripePayments.ach_form.confirm_failed'] = 'Δεν ήταν δυνατή η εξουσιοδότηση αυτού του τραπεζικού λογαριασμού. Παρακαλώ, δοκιμάστε να τον συνδέσετε ξανά.';
$lang['StripePayments.ach_form.current_account'] = 'Τρέχων τραπεζικός λογαριασμός: %1$s που τελειώνει σε %2$s';
$lang['StripePayments.ach_form.field_account_number'] = 'Αριθμός λογαριασμού';
$lang['StripePayments.ach_form.field_first_deposit'] = 'Πρώτη κατάθεση';
$lang['StripePayments.ach_form.field_holder_type'] = 'Τύπος κατόχου';
$lang['StripePayments.ach_form.field_holder_type_company'] = 'Εταιρεία';
$lang['StripePayments.ach_form.field_holder_type_individual'] = 'Ατομικό';
$lang['StripePayments.ach_form.field_routing_number'] = 'Αριθμός δρομολόγησης';
$lang['StripePayments.ach_form.field_second_deposit'] = 'Δεύτερη κατάθεση';
$lang['StripePayments.ach_form.field_type'] = 'Τύπος λογαριασμού';
$lang['StripePayments.ach_form.legacy_notice'] = 'Αυτός ο τραπεζικός λογαριασμός αποθηκεύτηκε μέσω μιας παλαιότερης ενσωμάτωσης που δεν υποστηρίζεται πλέον. Παρακαλούμε συνδέστε ξανά τον τραπεζικό σας λογαριασμό για να συνεχίσετε να πραγματοποιείτε πληρωμές μέσω αυτού.';
$lang['StripePayments.ach_form.mandate_accept'] = 'Αποδοχή και συνέχιση';
$lang['StripePayments.ach_form.mandate_authorization'] = 'Κάνοντας κλικ στο κουμπί «Αποδοχή και Συνέχιση», εξουσιοδοτείτε την %1$s να χρεώσει τον τραπεζικό λογαριασμό που αναφέρεται παραπάνω για οποιοδήποτε οφειλόμενο ποσό που προκύπτει από τη χρήση των υπηρεσιών του %1$s και/ή την αγορά προϊόντων από το %1$s, σύμφωνα με τον ιστότοπο %1$s και τους όρους χρήσης, έως ότου ανακληθεί η παρούσα εξουσιοδότηση. Μπορείτε να τροποποιήσετε ή να ακυρώσετε την παρούσα εξουσιοδότηση ανά πάσα στιγμή, αποστέλλοντας ειδοποίηση στο %1$s με προθεσμία 30 (τριάντα) ημερών.';
$lang['StripePayments.ach_form.mandate_future_usage'] = 'Εάν χρησιμοποιείτε τις υπηρεσίες της %1$s ή αγοράζετε πρόσθετα προϊόντα περιοδικά σύμφωνα με τους όρους της %1$s, εξουσιοδοτείτε την %1$s να χρεώνει περιοδικά τον τραπεζικό σας λογαριασμό. Οι πληρωμές που δεν εμπίπτουν στις τακτικές χρεώσεις που εγκρίνονται παραπάνω θα χρεώνονται μόνο μετά την εξουσιοδότησή σας.';
$lang['StripePayments.ach_form.not_collected'] = 'Παρακαλούμε συνδέστε τον τραπεζικό σας λογαριασμό και αποδεχτείτε την εξουσιοδότηση πριν συνεχίσετε.';
$lang['StripePayments.ach_form.pending_microdeposits'] = 'Ο τραπεζικός σας λογαριασμός έχει συνδεθεί. Θα στείλουμε μια μικρή κατάθεση σε αυτόν εντός 1-2 εργάσιμων ημερών, την οποία θα πρέπει να επιβεβαιώσετε προτού μπορέσετε να χρησιμοποιήσετε τον λογαριασμό.';
$lang['StripePayments.ach_form.replace_button'] = 'Χρησιμοποιήστε έναν διαφορετικό τραπεζικό λογαριασμό';
$lang['StripePayments.ach_form.verification_notice'] = 'Ο τραπεζικός λογαριασμός που έχει καταχωρηθεί προς το παρόν δεν έχει επαληθευτεί. Αν εισαγάγετε τα στοιχεία ενός νέου τραπεζικού λογαριασμού παρακάτω, ο παλαιός λογαριασμός θα αντικατασταθεί.';
$lang['StripePayments.ach_form.verified'] = 'Ο τραπεζικός σας λογαριασμός έχει συνδεθεί και επαληθευτεί.';
$lang['StripePayments.ach_form.working'] = 'Παρακαλώ περιμένετε...';
$lang['StripePayments.ach_verification_form.amounts_notice'] = 'Εάν η τράπεζά σας εμφανίζει δύο μικρές καταθέσεις αντί για κωδικό επαλήθευσης, αφήστε το παραπάνω πεδίο κενό και εισάγετε τα ποσά των καταθέσεων σε σεντ παρακάτω.';
$lang['StripePayments.ach_verification_form.field_descriptor_code'] = 'Κωδικός επαλήθευσης';
$lang['StripePayments.ach_verification_form.field_first_deposit'] = 'Πρώτη κατάθεση';
$lang['StripePayments.ach_verification_form.field_second_deposit'] = 'Δεύτερη κατάθεση';
$lang['StripePayments.ach_verification_form.notice'] = 'Στείλαμε μια μικρή κατάθεση στον τραπεζικό σας λογαριασμό. Εισάγετε τον εξαψήφιο κωδικό από το τραπεζικό σας αντίγραφο κίνησης για να επαληθεύσετε τον λογαριασμό.';
$lang['StripePayments.ach_verification_form.placeholder_descriptor_code'] = 'SM11AA';
$lang['StripePayments.ach_verification_form.tooltip_descriptor_code'] = 'Αυτός ο κωδικός 6 χαρακτήρων ξεκινά με τα γράμματα SM και εμφανίζεται στην περιγραφή μιας κατάθεσης ύψους 0,01 $ στο εκκαθαριστικό σας.';
$lang['StripePayments.charge_description'] = 'Χρέωση για %1$s';
$lang['StripePayments.charge_description_default'] = 'Χρέωση για καθορισμένο ποσό';
$lang['StripePayments.description'] = 'Χρησιμοποιεί τα στοιχεία Stripe και το Payment Request API για τον αυτόματο χειρισμό του 3D Secure και του SCA για την αποστολή πιστωτικών καρτών απευθείας μέσω του Stripe.';
$lang['StripePayments.heading_legacy_ach_accounts'] = 'Παλαιοί τραπεζικοί λογαριασμοί';
$lang['StripePayments.heading_migrate_accounts'] = 'Μετεγκατάσταση παλαιών λογαριασμών πληρωμών';
$lang['StripePayments.india_mandate_max_amount'] = 'Μέγιστο ποσό επαναλαμβανόμενης χρέωσης (Ινδία)';
$lang['StripePayments.india_mandate_max_amount_note'] = 'Απαιτείται για την ενεργοποίηση των αυτόματων επαναλαμβανόμενων χρεώσεων για κάρτες που έχουν εκδοθεί στην Ινδία. Πρόκειται για το μέγιστο ποσό που μπορεί να χρεωθεί σε μια τέτοια κάρτα σε οποιαδήποτε μελλοντική πληρωμή εκτός συνεδρίας, στο νόμισμα που επεξεργάζεται η συναλλαγή. Αφήστε το πεδίο κενό για να επιτρέψετε την αποθήκευση ινδικών καρτών χωρίς εγγραφή για αυτόματες επαναλαμβανόμενες χρεώσεις.';
$lang['StripePayments.migrate_accounts'] = 'Μετεγκατάσταση λογαριασμών';
$lang['StripePayments.name'] = 'Πληρωμές Stripe';
$lang['StripePayments.oauth.api_keys'] = 'Χρήση κλειδιών API';
$lang['StripePayments.oauth.badge_live'] = 'Ζωντανά';
$lang['StripePayments.oauth.badge_test'] = 'Δοκιμή';
$lang['StripePayments.oauth.connect'] = 'Σύνδεση με το Stripe';
$lang['StripePayments.oauth.connect_test'] = 'Ρυθμίστε το αντί για αυτό σε λειτουργία sandbox/δοκιμής';
$lang['StripePayments.oauth.connect_text'] = 'Συνδέστε τον λογαριασμό σας στο Stripe για να αρχίσετε να δέχεστε πληρωμές. Τα διαπιστευτήριά σας διαχειρίζονται αυτόματα, οπότε δεν χρειάζεται να αντιγράψετε ή να ανανεώσετε κλειδιά API.';
$lang['StripePayments.oauth.connected'] = 'Συνδεδεμένος με λογαριασμό Stripe %1$s';
$lang['StripePayments.oauth.convert'] = 'Μετάβαση στο Stripe Connect';
$lang['StripePayments.oauth.convert_restricted'] = 'Τα κλειδιά με περιορισμούς δεν μπορούν να μεταφερθούν απευθείας στο Stripe Connect.';
$lang['StripePayments.oauth.convert_text'] = 'Μεταβείτε στο Stripe Connect για να μην χρειάζεται πλέον να διαχειρίζεστε κλειδιά. Ο λογαριασμός σας και οι αποθηκευμένοι τρόποι πληρωμής διατηρούνται.';
$lang['StripePayments.oauth.disconnect'] = 'Αποσύνδεση';
$lang['StripePayments.oauth.modal_cancel'] = 'Ακύρωση';
$lang['StripePayments.oauth.modal_disconnect_text'] = 'Αυτό ανακαλεί την πρόσβαση της Blesta στον λογαριασμό σας στο Stripe και αφήνει την πύλη πληρωμών χωρίς ρυθμίσεις, οπότε δεν θα μπορούν να διεκπεραιωθούν περαιτέρω πληρωμές έως ότου ρυθμιστεί εκ νέου. Οι αποθηκευμένοι τρόποι πληρωμής των πελατών σας παραμένουν στον λογαριασμό σας στο Stripe και θα λειτουργήσουν ξανά αν επανασυνδεθείτε στον ίδιο λογαριασμό.';
$lang['StripePayments.oauth.modal_disconnect_title'] = 'Αποσύνδεση από το Stripe';
$lang['StripePayments.oauth.modal_reconnect_count'] = '%1$s Οι αποθηκευμένοι τρόποι πληρωμής λειτουργούν μόνο με τον τρέχοντα λογαριασμό.';
$lang['StripePayments.oauth.modal_reconnect_count_one'] = 'Ο ένας αποθηκευμένος τρόπος πληρωμής λειτουργεί μόνο με τον τρέχοντα λογαριασμό.';
$lang['StripePayments.oauth.modal_reconnect_submit'] = 'Συνέχεια στο Stripe';
$lang['StripePayments.oauth.modal_reconnect_test'] = 'Χρήση της δοκιμαστικής λειτουργίας';
$lang['StripePayments.oauth.modal_reconnect_text'] = 'Επιλέξτε έναν λογαριασμό στο Stripe. Η τρέχουσα σύνδεση θα παραμείνει ενεργή μέχρι να ολοκληρώσετε τη διαδικασία.';
$lang['StripePayments.oauth.modal_reconnect_title'] = 'Επανασύνδεση με το Stripe';
$lang['StripePayments.oauth.modal_replace_count'] = '%1$s οι αποθηκευμένοι τρόποι πληρωμής θα σταματήσουν να λειτουργούν.';
$lang['StripePayments.oauth.modal_replace_count_one'] = '1 αποθηκευμένος τρόπος πληρωμής θα σταματήσει να λειτουργεί.';
$lang['StripePayments.oauth.modal_replace_submit'] = 'Συνέχεια στο Stripe';
$lang['StripePayments.oauth.modal_replace_text'] = 'Τα κλειδιά API σας αντικαθίστανται από τον λογαριασμό που εξουσιοδοτείτε. Οι αποθηκευμένοι τρόποι πληρωμής παραμένουν στον τρέχοντα λογαριασμό και δεν θα λειτουργούν με τον νέο.';
$lang['StripePayments.oauth.modal_replace_title'] = 'Χρησιμοποιήστε έναν άλλο λογαριασμό Stripe';
$lang['StripePayments.oauth.pending'] = 'Εκτελείται διαδικασία εξουσιοδότησης μέσω Stripe.';
$lang['StripePayments.oauth.pending_cancel'] = 'Ακύρωση';
$lang['StripePayments.oauth.pending_connected'] = 'Εκτελείται διαδικασία εξουσιοδότησης μέσω Stripe. Η τρέχουσα σύνδεση θα παραμείνει ενεργή μέχρι να ολοκληρωθεί η διαδικασία.';
$lang['StripePayments.oauth.reconnect'] = 'Επανασύνδεση';
$lang['StripePayments.oauth.recovery'] = 'Η σύνδεση με το Stripe έχει διακοπεί. Κάντε κλικ στην επιλογή «Σύνδεση με το Stripe» για να ολοκληρώσετε τη ρύθμιση. Η επανασύνδεση στον ίδιο λογαριασμό Stripe θα επαναφέρει τους αποθηκευμένους τρόπους πληρωμής των πελατών σας.';
$lang['StripePayments.oauth.replace'] = 'Χρησιμοποιήστε έναν άλλο λογαριασμό';
$lang['StripePayments.oauth.revocation_pending'] = 'Δεν ήταν δυνατή η αποσύνδεση του λογαριασμού Stripe που είχε συνδεθεί προηγουμένως %1$s. Προσπαθήστε ξανά ή διαγράψτε τον από τον πίνακα ελέγχου του Stripe.';
$lang['StripePayments.oauth.revocation_retry'] = 'Επανάληψη';
$lang['StripePayments.oauth.use_api_keys'] = 'Χρησιμοποιήστε κλειδιά API αντ\' αυτού';
$lang['StripePayments.publishable_key'] = 'Κλειδί API που μπορεί να δημοσιευτεί';
$lang['StripePayments.request_three_d_secure'] = 'Ροή ελέγχου ταυτότητας 3D Secure';
$lang['StripePayments.request_three_d_secure_automatic'] = 'Επιτρέψτε στο Stripe να καθορίσει πότε θα παρουσιάσει μια πρόκληση 3D Secure';
$lang['StripePayments.request_three_d_secure_challenge'] = 'Παρουσίαση της πρόκλησης 3D Secure κάθε φορά που ένας πελάτης αποθηκεύει μια μέθοδο πληρωμής ή επεξεργάζεται μια μέθοδο πληρωμής (αποθηκευμένη ή μη αποθηκευμένη).';
$lang['StripePayments.request_three_d_secure_frictionless'] = 'Παρουσίαση πρόκλησης 3D Secure κάθε φορά που ένας πελάτης αποθηκεύει μια μέθοδο πληρωμής ή επεξεργάζεται μια μη αποθηκευμένη μέθοδο πληρωμής';
$lang['StripePayments.request_three_d_secure_note'] = 'Εάν είστε χρήστης της Stripe με έδρα την Ινδία, πριν αποθηκεύσετε μια νέα κάρτα στην Stripe, πρέπει πάντα να εκτελείτε έλεγχο ταυτότητας 3D Secure (3DS).';
$lang['StripePayments.secret_key'] = 'Μυστικό κλειδί API';
$lang['StripePayments.text_accounts_remaining'] = 'Υπολειπόμενοι λογαριασμοί: %1$s';
$lang['StripePayments.text_legacy_ach_accounts'] = 'Οι λογαριασμοί αυτοί συνεχίζουν να χρεώνονται κανονικά και δεν απαιτούν άμεση ενέργεια. Δεν μπορούν να μετατραπούν αυτόματα, καθώς η Stripe δεν επιτρέπει την εκ νέου αποθήκευση ενός αποθηκευμένου τραπεζικού λογαριασμού εκ μέρους ενός πελάτη. Για να μεταφέρετε έναν πελάτη στην τρέχουσα ενσωμάτωση, ζητήστε του να διαγράψει τον τραπεζικό λογαριασμό και να τον προσθέσει ξανά.';
$lang['StripePayments.text_migrate_accounts'] = 'Μπορείτε να μεταφέρετε αυτόματα τους λογαριασμούς πληρωμών που ήταν αποθηκευμένοι offsite από την παλιά πύλη Stripe σε αυτή την πύλη Stripe Payments. Οι λογαριασμοί που δεν είναι αποθηκευμένοι εκτός τοποθεσίας πρέπει να μεταφερθούν δημιουργώντας χειροκίνητα νέους λογαριασμούς πληρωμών. Για να αποφευχθούν οι χρονικές καθυστερήσεις, οι μετακινήσεις θα γίνονται σε παρτίδες των %1$s. Εκτελέστε αυτό το πρόγραμμα όσες φορές χρειάζεται για να μεταφερθούν όλοι οι λογαριασμοί πληρωμών.';
$lang['StripePayments.tooltip_india_mandate_max_amount'] = 'Σύμφωνα με τους κανονισμούς της RBI, για τις επαναλαμβανόμενες (εκτός συνεδρίας) χρεώσεις σε ινδικές κάρτες που υπερβαίνουν το εν λόγω ποσό, ο πελάτης θα πρέπει να πιστοποιήσει ξεχωριστά την πληρωμή.';
$lang['StripePayments.tooltip_publishable_key'] = 'Το Κλειδί δημοσίευσης API σας είναι συγκεκριμένο είτε για τη ζωντανή είτε για τη δοκιμαστική λειτουργία. Βεβαιωθείτε ότι χρησιμοποιείτε το σωστό κλειδί.';
$lang['StripePayments.tooltip_secret_key'] = 'Το μυστικό κλειδί API είναι συγκεκριμένο είτε για τη λειτουργία live είτε για τη δοκιμαστική λειτουργία. Βεβαιωθείτε ότι χρησιμοποιείτε το σωστό κλειδί.';
$lang['StripePayments.warning_legacy_ach_accounts'] = '%1$s οι τραπεζικοί λογαριασμοί εξακολουθούν να αποθηκεύονται μέσω μιας ενσωμάτωσης που η Stripe έχει καταργήσει.';
$lang['StripePayments.warning_migrate_accounts'] = 'Μην απεγκαταστήσετε την παλιά πύλη Stripe μέχρι να ολοκληρώσετε τη χρήση αυτού του εργαλείου μετάβασης. Με αυτόν τον τρόπο, το εργαλείο θα καταστεί μη προσβάσιμο.';
$lang['StripePayments.webhook'] = 'Webhook λωρίδας';
$lang['StripePayments.webhook_note'] = 'Συνιστάται να ρυθμίσετε το ακόλουθο url ως Webhook για τα συμβάντα "payment_intent" και "charge" στο λογαριασμό σας στο Stripe.';

