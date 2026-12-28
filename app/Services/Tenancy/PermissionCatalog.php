<?php
namespace App\Services\Tenancy;
final class PermissionCatalog
{
 public const ALL=[
  'dashboard.view','profile.update','vessels.view','vessels.manage','vacancies.view','vacancies.manage',
  'crew.view','crew.manage','documents.view','documents.manage','applications.view','applications.manage',
  'payroll.view','payroll.create','payroll.approve','payroll.dispatch','payroll.confirm',
  'users.view','users.manage','roles.view','roles.manage','reports.view','reports.export',
  'contracts.view','contracts.manage','alerts.view'
 ];
 public const AGENCY_DEFAULT=['dashboard.view','profile.update','crew.view','crew.manage','documents.view','documents.manage','vacancies.view','vacancies.manage','applications.view','applications.manage','contracts.view','contracts.manage','payroll.view','reports.view','reports.export','alerts.view'];
 public const SHIPOWNER_DEFAULT=['dashboard.view','profile.update','vessels.view','vessels.manage','vacancies.view','vacancies.manage','applications.view','applications.manage','contracts.view','contracts.manage','payroll.view','reports.view','reports.export'];
}
