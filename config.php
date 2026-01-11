<?php
// Set Hungarian timezone
date_default_timezone_set('Europe/Budapest');

// Categories
const CATEGORIES = [
  1 => 'Small local project',
  2 => 'Large local project',
  3 => 'Budapest for Opportunity',
  4 => 'Green Budapest',
];

// Statuses
const STATUS_PENDING  = 'pending';
const STATUS_APPROVED = 'approved';
const STATUS_REJECTED = 'rejected';
const VOTING_DAYS = 14;