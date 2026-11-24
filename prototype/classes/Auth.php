<?php
/**
 * Class Auth
 *
 * Handles PHP session lifecycle and Role-Based Access Control (RBAC) route guards[cite: 1].
 *
 * @package MunicipalLibrary\Classes
 */
// TODO:
//   1. Initialize session safely and store user_id, username, and role_id upon login[cite: 1].
//   2. logout(): Destroy active session data and redirect to index.php[cite: 1].
//   3. requireLogin(): Redirect unauthenticated users to login.php[cite: 1].
//   4. requireRole(int $allowedRoleId): Redirect mismatched roles to forbidden.php ("Forbidden Action")[cite: 1].