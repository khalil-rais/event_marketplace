<?php declare(strict_types = 1);

namespace Drupal\top_destination;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a top destination entity type.
 */
interface TopDestinationInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
