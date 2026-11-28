<?php

use App\Base\Service\UserService;
use App\Base\Service\EnclosureRouterService;
use App\Base\Service\EnclosureReminderService;
use App\Base\Service\PhonereminderService;
use App\Base\Service\DeviceUserService;
use App\Base\Service\EnclosureService;
use App\Base\Service\DeviceusermobileService;
use App\Base\Service\TutorService;
use App\Base\Service\PhonerealertsService;
use \App\Base\Service\SendMailService;
use \App\Base\Service\CronService;
use Doctrine\Common\Annotations\AnnotationReader;
use Doctrine\Common\Cache\FilesystemCache;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\AnnotationDriver;
use Doctrine\ORM\Tools\Setup;
use Slim\Container;

$container['logger'] = function($c) {
    $logger = new \Monolog\Logger('my_logger');
    $file_handler = new \Monolog\Handler\StreamHandler("../logs/app.log");
    $logger->pushHandler($file_handler);
    return $logger;
};

$container['em'] = function (Container $c): EntityManager {
    $config = Setup::createAnnotationMetadataConfiguration(
                    $c['settings']['doctrine']['metadata_dirs'],
                    $c['settings']['doctrine']['dev_mode']
    );

    $config->setMetadataDriverImpl(
            new AnnotationDriver(
                    new AnnotationReader,
                    $c['settings']['doctrine']['metadata_dirs']
            )
    );

    $config->setMetadataCacheImpl(
            new FilesystemCache(
                    $c['settings']['doctrine']['cache_dir']
            )
    );

    return EntityManager::create(
                    $c['settings']['doctrine']['connection'],
                    $config
    );
};

$container['disphelperconfigservice'] = function (Container $c): array {


    return $c['settings']['disphelper'];
};

$container['userservice'] = function (Container $c): UserService {

    $retval = new UserService($c->get('em'), $c->get("request"), $c->get("disphelperconfigservice"));
    return $retval;
};

$container['enclosurerouterservice'] = function (Container $c): EnclosureRouterService {

    $retval = new EnclosureRouterService($c->get('em'), $c->get('userservice'));
    return $retval;
};


$container['phonereminderservice'] = function (Container $c): PhonereminderService {

    $retval = new PhonereminderService($c->get('em'), $c->get('userservice'));
    return $retval;
};

$container['enclosurereminderservice'] = function (Container $c): EnclosureReminderService {

    $retval = new EnclosureReminderService($c->get('em'), $c->get('userservice'));
    return $retval;
};

$container['deviceuserservice'] = function (Container $c): DeviceUserService {

    $retval = new DeviceUserService($c->get('em'), $c->get('userservice'));
    return $retval;
};
$container['enclosureservice'] = function (Container $c): EnclosureService {

    $retval = new EnclosureService($c->get('em'), $c->get('userservice'));
    return $retval;
};


$container['deviceusermobileservice'] = function (Container $c): DeviceusermobileService {

    $retval = new DeviceusermobileService($c->get('em'), $c->get('userservice'), $c->get('deviceuserservice'));
    return $retval;
};


$container['tutorservice'] = function (Container $c): TutorService {

    $retval = new TutorService($c->get('em'));
    return $retval;
};


$container['phonealertservice'] = function (Container $c): PhonerealertsService {

    $retval = new PhonerealertsService($c->get('em'), $c->get('userservice'));
    return $retval;
};


$container['sendmailservice'] = function (Container $c): SendMailService {
    $retval = new SendMailService($c->get("disphelperconfigservice")['smtpserveraddress'], $c->get("disphelperconfigservice")['smtpserverport'], $c->get("disphelperconfigservice")['smptserverusername'], $c->get("disphelperconfigservice")['smptserverpassword'], $c->get("disphelperconfigservice")['smptserverauth'], $c->get("disphelperconfigservice")['smptserversecurity']);
    return $retval;
};

$container['cronservice'] = function (Container $c): CronService {
    $retval = new CronService($c->get('em'),$c->get('sendmailservice'), $c->get("disphelperconfigservice"));
    return $retval;
};
