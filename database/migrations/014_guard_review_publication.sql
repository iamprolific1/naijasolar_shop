CREATE TRIGGER trg_reviews_publication_insert
BEFORE INSERT ON reviews
FOR EACH ROW
BEGIN
 IF NEW.publication_status = 'approved' AND (NEW.verification_status <> 'verified' OR NEW.publication_consent_at IS NULL) THEN
   SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Published reviews require verification and publication consent.';
 END IF;
END
