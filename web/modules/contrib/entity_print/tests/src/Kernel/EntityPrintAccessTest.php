<?php

namespace Drupal\Tests\entity_print\Kernel;

use Drupal\Core\Session\AccountInterface;
use Drupal\entity_print\Controller\EntityPrintController;
use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\node\Traits\ContentTypeCreationTrait;
use Drupal\Tests\node\Traits\NodeCreationTrait;
use Drupal\Tests\user\Traits\UserCreationTrait;

/**
 * @coversDefaultClass \Drupal\entity_print\Controller\EntityPrintController
 * @group entity_print
 */
class EntityPrintAccessTest extends KernelTestBase {

  use UserCreationTrait;
  use NodeCreationTrait;
  use ContentTypeCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'node',
    'field',
    'text',
    'filter',
    'entity_print',
  ];

  /**
   * The node object to test against.
   *
   * @var \Drupal\node\Entity\Node
   */
  protected $node;

  /**
   * {@inheritdoc}
   */
  public function setUp(): void {
    parent::setUp();
    $this->installSchema('system', ['sequences']);
    $this->installSchema('node', ['node_access']);
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installConfig(['system', 'node', 'filter', 'field']);

    // Discard user 1 which causes havoc with access tests.
    $this->createUser();
    $this->createContentType(['type' => 'page', 'name' => 'Page']);
    $this->createContentType(['type' => 'article', 'name' => 'Article']);
  }

  /**
   * Test access permissions.
   *
   * @covers ::checkAccess
   * @dataProvider accessPermissionsDataProvider
   */
  public function testAccessPermissions($permissions, $expected_access) {
    $id = $this->createNode()->id();
    $account = $this->createUser($permissions);
    $this->container->get('current_user')->setAccount($account);
    $controller = EntityPrintController::create($this->container);
    $result = $controller->checkAccess('pdf', 'node', $id);
    $this->assertSame($expected_access, $result->isAllowed());
    $this->assertContains('user.permissions', $result->getCacheContexts());
  }

  /**
   * Data provider to test access with different combinations of permissions.
   */
  public static function accessPermissionsDataProvider() {
    return [
      'Permission "bypass entity print access" only cannot view PDF.' =>
        [['bypass entity print access'], FALSE],
      'Permission "access content" only cannot view PDF.' =>
        [['access content'], FALSE],
      'Permission "access content" and "bypass entity print access" can view PDF.' =>
        [['bypass entity print access', 'access content'], TRUE],
      'Per entity type permissions allow access.' =>
        [['entity print access type node', 'access content'], TRUE],
      'Per bundle permissions allow access.' =>
        [['entity print access bundle page', 'access content'], TRUE],
      'Incorrect entity type permission cannot access' =>
        [['entity print access type user', 'access content'], FALSE],
      'Incorrect bundle permissions cannot access' =>
        [['entity print access bundle article', 'access content'], FALSE],
      'No permissions cannot access' =>
        [[], FALSE],
    ];
  }

  /**
   * Test invalid route parameters.
   *
   * @covers ::checkAccess
   * @dataProvider invalidRouteParametersDataProvider
   */
  public function testInvalidRouteParameters($entity_type, $entity_id, $export_type) {
    $entity_id = $entity_id ?: $this->createNode()->id();
    $account = $this->createUser([
      'bypass entity print access',
      'access content',
    ]);
    $this->assertFalse($this->checkAccess($account, $entity_type, $entity_id, $export_type));
  }

  /**
   * Data provider for invalid route params.
   */
  public static function invalidRouteParametersDataProvider() {
    return [
      'Invalid entity type triggers access denied.' =>
        ['invalid', FALSE, 'pdf'],
      'Invalid entity id triggers access denied.' =>
        ['node', 'invalid-entity-id', 'pdf'],
      'Invalid export type triggers access denied.' =>
        ['node', FALSE, 'invalid-export-type'],
    ];
  }

  /**
   * Test access for a non-node entity type.
   *
   * @covers ::checkAccess
   */
  public function testSecondaryEntityTypeAccess() {
    // User with print entity type user permissions and entity view.
    $account = $this->createUser([
      'entity print access type user',
      'access content',
    ]);
    $this->assertTrue($this->checkAccess($account, 'user', $account->id()), 'User with "type user" permission and access content permission is allowed to see the content.');
  }

  /**
   * Test access to print a node revision.
   *
   * @covers ::checkAccess
   * @dataProvider revisionAccessDataProvider
   */
  public function testRevisionAccess(array $permissions, bool $unpublish, bool $expected_access) {
    $node = $this->createNode(['type' => 'page', 'status' => 1]);
    $revision_id = $node->getRevisionId();

    $node->setNewRevision(TRUE);
    if ($unpublish) {
      $node->setUnpublished();
    }
    $node->save();

    $account = $this->createUser($permissions);
    $this->container->get('current_user')->setAccount($account);
    $controller = EntityPrintController::create($this->container);
    $this->assertSame($expected_access, $controller->checkAccess('pdf', 'node', $node->id(), $revision_id)->isAllowed());
  }

  /**
   * Data provider for testRevisionAccess().
   */
  public static function revisionAccessDataProvider() {
    return [
      'Print permission without a revision permission cannot print a revision.' =>
        [['bypass entity print access', 'access content'], FALSE, FALSE],
      'Per entity type permission without a revision permission cannot print a revision.' =>
        [['entity print access type node', 'access content'], FALSE, FALSE],
      'Per bundle permission without a revision permission cannot print a revision.' =>
        [['entity print access bundle page', 'access content'], FALSE, FALSE],
      'Revision permission without a print permission cannot print a revision.' =>
        [['view all revisions', 'access content'], FALSE, FALSE],
      'Print and "view all revisions" permissions can print a revision.' =>
        [['entity print access type node', 'view all revisions', 'access content'], FALSE, TRUE],
      'Print and per bundle revision permissions can print a revision.' =>
        [['entity print access bundle page', 'view page revisions', 'access content'], FALSE, TRUE],
      'Incorrect bundle revision permission cannot print a revision.' =>
        [['entity print access type node', 'view article revisions', 'access content'], FALSE, FALSE],
      'Revision of an unpublished node cannot be printed.' =>
        [['bypass entity print access', 'view all revisions', 'access content'], TRUE, FALSE],
      'Revision of an unpublished node can be printed with "bypass node access".' =>
        [['bypass entity print access', 'view all revisions', 'bypass node access', 'access content'], TRUE, TRUE],
    ];
  }

  /**
   * Tests edge cases and security guards in revision and entity type access.
   *
   * @covers ::checkAccess
   */
  public function testRevisionAndEntityTypeSecurityGuards() {
    $node_a = $this->createNode(['type' => 'page', 'status' => 1]);
    $node_b = $this->createNode(['type' => 'page', 'status' => 1]);

    $account = $this->createUser([
      'bypass entity print access',
      'view all revisions',
      'access content',
      'administer permissions',
    ]);
    $this->container->get('current_user')->setAccount($account);
    $controller = EntityPrintController::create($this->container);

    // Falsy revision ID '0' must be denied rather than loading default entity.
    $this->assertTrue($controller->checkAccess('pdf', 'node', $node_a->id(), '0')->isForbidden());

    // Revision belonging to a different entity must be denied.
    $this->assertTrue($controller->checkAccess('pdf', 'node', $node_a->id(), $node_b->getRevisionId())->isForbidden());

    // Revision ID on a non-revisionable entity type must be denied cleanly.
    $this->assertTrue($controller->checkAccess('pdf', 'user', $account->id(), 1)->isForbidden());

    // Config entity without an entity_print handler must be denied cleanly.
    $this->assertTrue($controller->checkAccess('pdf', 'user_role', 'anonymous')->isForbidden());
    $this->assertTrue($controller->checkAccess('pdf', 'user_role', 'anonymous', 1)->isForbidden());
  }

  /**
   * Checks access for the user to print the view.
   *
   * @param \Drupal\Core\Session\AccountInterface $account
   *   The account we're checking against.
   * @param string $entity_type
   *   The entity type string.
   * @param string $entity_id
   *   The entity id.
   * @param string $export_type
   *   The export type.
   *
   * @return bool
   *   TRUE if the user has access otherwise FALSE.
   */
  protected function checkAccess(AccountInterface $account, $entity_type, $entity_id, $export_type = 'pdf') {
    $this->container->get('current_user')->setAccount($account);
    $controller = EntityPrintController::create($this->container);
    return $controller->checkAccess($export_type, $entity_type, $entity_id)->isAllowed();
  }

}
