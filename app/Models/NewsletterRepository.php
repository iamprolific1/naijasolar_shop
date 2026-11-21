<?php
declare(strict_types=1);
namespace NaijaSolarShop\Models;

use NaijaSolarShop\Core\Database;
use PDO;

final class NewsletterRepository
{
    public function findByEmail(string $email): ?array
    {
        $q = Database::connection()->prepare('SELECT * FROM newsletter_subscribers WHERE email_normalized=? LIMIT 1');
        $q->execute([$email]);
        return $q->fetch() ?: null;
    }

    public function canSendConfirmation(string $email): bool
    {
        $q = Database::connection()->prepare('SELECT last_confirmation_sent_at IS NULL OR last_confirmation_sent_at < (NOW() - INTERVAL 15 MINUTE) FROM newsletter_subscribers WHERE email_normalized=? LIMIT 1');
        $q->execute([$email]);
        $allowed=$q->fetchColumn();
        return $allowed===false||(bool)$allowed;
    }

    public function createPending(string $email, string $tokenHash, string $unsubscribeHash, string $source): void
    {
        $pdo = Database::connection();
        $existing = $this->findByEmail($email);
        if ($existing) {
            if ($existing['status'] === 'active') return;
            $q = $pdo->prepare("UPDATE newsletter_subscribers SET status='pending_confirmation', consent_at=NOW(), consent_source=?, confirmation_token_hash=?, confirmation_expires_at=DATE_ADD(NOW(), INTERVAL 24 HOUR), confirmed_at=NULL, unsubscribed_at=NULL, unsubscribe_token_hash=?, last_confirmation_sent_at=NOW() WHERE id=?");
            $q->execute([$source, $tokenHash, $unsubscribeHash, $existing['id']]);
            return;
        }
        $q = $pdo->prepare("INSERT INTO newsletter_subscribers (email,email_normalized,status,consent_at,consent_source,confirmation_token_hash,confirmation_expires_at,unsubscribe_token_hash,last_confirmation_sent_at) VALUES (?,?, 'pending_confirmation',NOW(),?, ?,DATE_ADD(NOW(),INTERVAL 24 HOUR),?,NOW())");
        $q->execute([$email, $email, $source, $tokenHash, $unsubscribeHash]);
    }

    public function confirm(string $tokenHash): bool
    {
        $q=Database::connection()->prepare("UPDATE newsletter_subscribers SET status='active',confirmed_at=NOW(),confirmation_token_hash=NULL,confirmation_expires_at=NULL WHERE confirmation_token_hash=? AND status='pending_confirmation' AND confirmation_expires_at>NOW()");
        $q->execute([$tokenHash]);
        return $q->rowCount()===1;
    }

    public function unsubscribe(string $tokenHash): bool
    {
        $q=Database::connection()->prepare("UPDATE newsletter_subscribers SET status='unsubscribed',unsubscribed_at=NOW(),confirmation_token_hash=NULL,confirmation_expires_at=NULL WHERE unsubscribe_token_hash=? AND status <> 'unsubscribed'");
        $q->execute([$tokenHash]);
        return $q->rowCount()===1;
    }

    public function paginate(string $status, string $search, int $page=1, int $perPage=30): array
    {
        $where=[];$values=[];
        if (in_array($status,['pending_confirmation','active','unsubscribed'],true)) {$where[]='status=?';$values[]=$status;}
        if ($search!=='') {$where[]='email LIKE ?';$values[]='%'.$search.'%';}
        $clause=$where?' WHERE '.implode(' AND ',$where):'';
        $pdo=Database::connection();$count=$pdo->prepare('SELECT COUNT(*) FROM newsletter_subscribers'.$clause);$count->execute($values);$total=(int)$count->fetchColumn();
        $pages=max(1,(int)ceil($total/$perPage));$page=min(max(1,$page),$pages);
        $q=$pdo->prepare('SELECT email,status,consent_at,consent_source,confirmed_at,unsubscribed_at,created_at FROM newsletter_subscribers'.$clause.' ORDER BY created_at DESC LIMIT ? OFFSET ?');
        foreach($values as $i=>$value)$q->bindValue($i+1,$value);$q->bindValue(count($values)+1,$perPage,PDO::PARAM_INT);$q->bindValue(count($values)+2,($page-1)*$perPage,PDO::PARAM_INT);$q->execute();
        return ['items'=>$q->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>$pages];
    }

    public function activeConfirmed(): array
    {
        return Database::connection()->query("SELECT email,consent_at,consent_source,confirmed_at,created_at FROM newsletter_subscribers WHERE status='active' AND confirmed_at IS NOT NULL ORDER BY confirmed_at")->fetchAll();
    }
}
