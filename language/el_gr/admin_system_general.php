<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.el_gr
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'Ο κατάλογος cache πρέπει να είναι ένας υπάρχων κατάλογος με δυνατότητα εγγραφής.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'Η αλλαγή του καταλόγου cache δεν μπορεί να εφαρμοστεί επειδή το αρχείο marker στο config/cache.dir.php δεν μπορεί να εγγραφεί ή να αφαιρεθεί. Χορηγήστε δικαιώματα εγγραφής στον κατάλογο config (και στο αρχείο marker, αν υπάρχει) και δοκιμάστε ξανά.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Οι κατάλογοι upload, temp, log, cache και root του ιστού πρέπει να είναι απόλυτες διαδρομές και δεν πρέπει να περιέχουν τμήματα "." ή "..".';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'Η επέκταση mbstring απαιτείται για αυτή τη λειτουργία.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'Ο κατάλογος καταγραφής πρέπει να βρίσκεται εκτός της ρίζας εγγράφων του διακομιστή ιστού και του καταλόγου εγκατάστασης του Blesta.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'Ο ριζικός κατάλογος ιστού πρέπει να είναι ο ριζικός κατάλογος εγγράφων του διακομιστή ιστού που φιλοξενεί την παρούσα εγκατάσταση.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Οι κατάλογοι upload, temp και log πρέπει να βρίσκονται εκτός του ριζικού καταλόγου του ιστού.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'Ο κατάλογος «temp» πρέπει να βρίσκεται εκτός του ριζικού καταλόγου εγγράφων του διακομιστή ιστού και του καταλόγου εγκατάστασης του Blesta.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'Ο κατάλογος αποστολής αρχείων πρέπει να υπάρχει και να βρίσκεται εκτός της ρίζας εγγράφων του διακομιστή ιστού και του καταλόγου εγκατάστασης του Blesta.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'Το PHP open_basedir είναι ενεργοποιημένο. Η πρόσβαση στα αρχεία περιορίζεται σε: %1$s. Δεν είναι δυνατή η πρόσβαση σε καταλόγους εκτός αυτών των διαδρομών.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Επιλέξτε αυτό το πλαίσιο μόνο εάν έχετε προσθέσει έναν ορισμό γλώσσας για αυτόν τον τύπο πληρωμής στο προσαρμοσμένο αρχείο γλώσσας.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Όταν έχει οριστεί ως χρεωστική, οι συναλλαγές που χρησιμοποιούν αυτόν τον τύπο πληρωμής θεωρούνται συναλλαγές βάσει εισοδήματος, ενώ οι πιστωτικές συναλλαγές δεν βασίζονται σε εισόδημα.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'Ο τύπος πληρωμής "%1$s" δημιουργήθηκε με επιτυχία!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'Οι ρυθμίσεις Basic Setup ενημερώθηκαν με επιτυχία!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'Ο τύπος πληρωμής "%1$s" διαγράφηκε επιτυχώς!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'Ο τύπος πληρωμής "%1$s" ενημερώθηκε επιτυχώς!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'Οι ρυθμίσεις GeoIP ενημερώθηκαν με επιτυχία!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'Το κλειδί άδειας χρήσης σας ενημερώθηκε επιτυχώς!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'Οι ρυθμίσεις συντήρησης ενημερώθηκαν με επιτυχία!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'Όταν επιλεγεί, το Blesta θα υποθέσει ότι βρίσκεται πίσω από έναν διακομιστή μεσολάβησης και θα προσδιορίσει τις διευθύνσεις IP από μια κεφαλίδα x-forwarded-for που παρέχεται από τον διακομιστή μεσολάβησης. Θα πρέπει να τσεκάρετε αυτή τη ρύθμιση μόνο αν η επικεφαλίδα x-forwarded-for είναι αξιόπιστη.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Αυτή η τιμή αντιπροσωπεύει την πλήρη διαδρομή του διακομιστή όπου το Blesta θα πρέπει να γράφει τα αποθηκευμένα αρχεία. Αυτός ο κατάλογος πρέπει να είναι εγγράψιμος από τον χρήστη web και τον χρήστη cron του διακομιστή. Για λόγους ασφαλείας, αυτή η διαδρομή θα πρέπει να βρίσκεται έξω από τη ρίζα του ιστού. αν πρέπει να βρίσκεται μέσα στη ρίζα του ιστού, το Blesta θα γράψει ένα αρχείο .htaccess ως μερικό μετριασμό, αλλά οι διαμορφώσεις διακομιστή που αγνοούν τη .htaccess (όπως ο Nginx) δεν παρέχουν τέτοια προστασία.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Αυτό είναι το κλειδί άδειας χρήσης του Blesta. Εάν λάβετε ένα νέο κλειδί άδειας χρήσης, εισαγάγετε το εδώ.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'Η Πολιτική εναλλαγής καθορίζει το χρονικό διάστημα διατήρησης των περισσότερων δεδομένων καταγραφής της εταιρείας. Το αρχείο διαμόρφωσης συστήματος μπορεί να ορίσει πρόσθετες ρυθμίσεις διατήρησης αρχείων καταγραφής.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Αυτή η τιμή αντιπροσωπεύει την πλήρη διαδρομή του διακομιστή όπου το Blesta θα πρέπει να γράφει τα αρχεία καταγραφής. Αυτός ο κατάλογος πρέπει να είναι εγγράψιμος από τον χρήστη web και τον χρήστη cron του διακομιστή.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'Όταν βρίσκεται σε κατάσταση συντήρησης, μόνο οι χρήστες του προσωπικού μπορούν να χρησιμοποιούν το σύστημα. Όλοι οι άλλοι χρήστες θα οδηγούνται στη σελίδα σύνδεσης και θα εμφανίζεται ο λόγος συντήρησης.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Αυτός ο λόγος συντήρησης θα εμφανίζεται σε χρήστες που δεν ανήκουν στο προσωπικό και έχουν πρόσβαση στο σύστημα όταν είναι ενεργοποιημένη η λειτουργία συντήρησης.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Αυτή η τιμή αντιπροσωπεύει την πλήρη διαδρομή του διακομιστή προς τον ριζικό κατάλογο εγγράφων του διακομιστή ιστού (π.χ. /home/user/public_html/). Αυτή δεν είναι απαραίτητα η διαδρομή προς τον κατάλογο στον οποίο είναι εγκατεστημένο το Blesta.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Αυτή η τιμή αντιπροσωπεύει την πλήρη διαδρομή του διακομιστή στο σημείο όπου το Blesta θα πρέπει να γράφει προσωρινά αρχεία. Αυτός ο κατάλογος πρέπει να είναι εγγράψιμος από τον χρήστη web και τον χρήστη cron του διακομιστή.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Αυτή η τιμή αντιπροσωπεύει την πλήρη διαδρομή του διακομιστή όπου το Blesta θα πρέπει να γράψει τα αρχεία που έχουν μεταφορτωθεί. Αυτός ο κατάλογος πρέπει να είναι εγγράψιμος από τον χρήστη web και τον χρήστη cron του διακομιστή.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Δημιουργία τύπου πληρωμής';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Χρήση Ορισμός γλώσσας';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Όνομα';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Τύπος';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Δημιουργία τύπου πληρωμής';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Ρυθμίσεις > Σύστημα > Γενικά > Δημιουργία τύπου πληρωμής';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Βασική ρύθμιση';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Ενημέρωση ρυθμίσεων';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'Η εγκατάστασή μου βρίσκεται πίσω από έναν διακομιστή μεσολάβησης ή έναν εξισορροπιστή φορτίου';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Κατάλογος κρυφής μνήμης';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Πολιτική εναλλαγής';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Κατάλογος αρχείων καταγραφής';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Root Web Directory';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Κατάλογος Temp';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Κατάλογος μεταφορτώσεων';
$lang['AdminSystemGeneral.basic.page_title'] = 'Ρυθμίσεις > Σύστημα > Γενικά > Βασική ρύθμιση';
$lang['AdminSystemGeneral.basic.text_day'] = 'Ημέρα';
$lang['AdminSystemGeneral.basic.text_days'] = 'Ημέρες';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'Αναμένεται "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Ποτέ μην περιστρέφετε το ημερολόγιο';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Δεν μπορεί να γραφτεί';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Γράψιμο';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Επεξεργασία τύπου πληρωμής';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Χρήση Ορισμός γλώσσας';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Όνομα';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Τύπος';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Ενημέρωση τύπου πληρωμής';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Ρυθμίσεις > Σύστημα > Γενικά > Επεξεργασία τύπου πληρωμής';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'Ενεργοποίηση GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Ενημέρωση ρυθμίσεων';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Ρυθμίσεις > Σύστημα > Γενικά > Ρυθμίσεις GeoIP';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s υπάρχει.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s δεν υπάρχει.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'Το GeoIP απαιτεί τη δυαδική βάση δεδομένων GeoLite City, την οποία μπορείτε να κατεβάσετε από το λογαριασμό σας στη διεύθυνση <a target="_blank" href="%1$s">%1$s</a>. Το αρχείο θα πρέπει να αποσυμπιεστεί και να μεταφορτωθεί στη διεύθυνση:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Εγγραφείτε για λογαριασμό MaxMind';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Χρησιμοποιήστε το email καλωσορίσματος για να ορίσετε τον κωδικό πρόσβασής σας';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Συνδεθείτε στο λογαριασμό σας';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'Στο "GeoIP2 / GeoLite2 > Download Files" κατεβάστε το δυαδικό αρχείο GeoLite2-City';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Ανεβάστε αυτό το αρχείο στην εγκατάσταση του Blesta στη διαδρομή που σημειώνεται παρακάτω';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'Το GeoIP μπορεί να ενεργοποιηθεί εδώ, παρέχοντας στο Blesta τη λειτουργικότητα των υπηρεσιών εντοπισμού θέσης GeoIP. Η ενεργοποίησή της θα επιτρέψει σε ορισμένες λειτουργίες να επωφεληθούν από τις υπηρεσίες τοποθεσίας.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Κλειδί άδειας χρήσης';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Κλειδί άδειας χρήσης';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Ενημέρωση ρυθμίσεων';
$lang['AdminSystemGeneral.license.page_title'] = 'Ρυθμίσεις > Σύστημα > Γενικά > Κλειδί άδειας χρήσης';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Συντήρηση';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Ενεργοποίηση λειτουργίας συντήρησης';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Λόγος συντήρησης';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Ενημέρωση ρυθμίσεων';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Ρυθμίσεις > Σύστημα > Γενικά > Συντήρηση';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Τύποι πληρωμών';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Δημιουργία τύπου πληρωμής';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Χρήσεις Ορισμός γλώσσας';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Όνομα';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Δράσεις';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Τύπος';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'Η διαγραφή αυτού του τύπου πληρωμής θα έχει ως αποτέλεσμα όλες οι συναλλαγές που χρησιμοποιούν αυτόν τον τύπο πληρωμής να οριστούν σε "άλλο". Είστε σίγουροι ότι θέλετε να διαγράψετε αυτόν τον τύπο πληρωμής;';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Δεν υπάρχουν τύποι πληρωμής.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Διαγραφή';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Επεξεργασία';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Ρυθμίσεις > Σύστημα > Γενικά > Τύποι πληρωμών';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Όχι';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Ναι';

