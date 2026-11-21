CREATE TRIGGER trg_reviews_verification_insert
BEFORE INSERT ON reviews
FOR EACH ROW
BEGIN
 IF NEW.verification_status = 'verified' AND NEW.verified_by_admin_id IS NULL THEN
   SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Verified reviews require an admin identity.';
 END IF;
 IF NEW.verification_status = 'unverified' AND NEW.verified_by_admin_id IS NOT NULL THEN
   SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Unverified reviews cannot have a verifying admin.';
 END IF;
END
