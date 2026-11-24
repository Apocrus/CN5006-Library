<?php
/**
 * Class User
 *
 * Manages user registration, credential verification, and database persistence[cite: 1].
 *
 * @package MunicipalLibrary\Classes
 */
// TODO:
//   1. register(): Validate inputs server-side, verify registration code (MEMB2026 / LIBR2026)[cite: 1],
//      hash password via password_hash(), and insert user into `users` table[cite: 1].
//   2. login(): Fetch user by email, verify password via password_verify()[cite: 1],
//      and return user data (user_id, username, role_id) on success[cite: 1].