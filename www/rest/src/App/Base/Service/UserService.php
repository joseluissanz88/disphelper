<?php

namespace App\Base\Service;

use App\Base\Lib\JWTUtils;
use App\Base\DTO\UsersDTO;
use App\Base\DTO\RoleDTO;
use App\Base\DTO\AccountDTO;

class UserService {

    private $em;
    private $request;
    private $config;

    public function __construct(\Doctrine\ORM\EntityManager $em, \Slim\Http\Request $request, array $config) {


        $this->em = $em;
        $this->request = $request;
        $this->config = $config;
    }

    public function login($email, $password) {

        $user = NULL;
        $retval = FALSE;

        $user = $this->em->getRepository('Users')->findOneBy(array('email' => $email));
        $retval = ($user !== NULL && strtoupper($user->getPassword()) === strtoupper(hash("sha256", $password)));

        return $retval;
    }

    public function getCurrentUser() {


        $token = "";
        $user = NULL;
        $retval = NULL;



        if (count($this->request->getHeader('Authorization')) >= 1 && $this->request->getHeader('Authorization')[0] !== NULL && strlen($this->request->getHeader('Authorization')[0]) >= 9 && substr($this->request->getHeader('Authorization')[0], 0, 8) === "Bearer: ") {


            $token = substr($this->request->getHeader('Authorization')[0], 8);
            try {


                $token = (new JWTUtils($this->config['secret']))->decodeToken($token);
                $user = $this->em->getRepository("Users")->findOneBy(array('email' => $token->data->email));
                $retval = new UsersDTO($user->getId(), $user->getEmail(), new RoleDTO($user->getRole()->getId(), $user->getRole()->getRole()));
                if ($user->getRole()->getId() === 2) {

                    $user = $this->em->getRepository("DeviceUser")->find($user->getId());
                    $retval->setName($user->getName());
                    $retval->setLastname($user->getLastname());                   
                    $retval->setPublichealtinfo($user->getPublichealtinfo());
                    if ($user->getTutor() != null) {
                        $user = $this->em->getRepository('UserPhones')->findOneBy(array('user' => $user->getTutor()->getId()->getId()));
                        if ($user !== NULL && $user->getPhone() !== NULL and trim($user->getPhone()) !== "") {
                            $retval->setTutorphone(trim($user->getPhone()));
                        }
                    }
                }
            } catch (\Exception $ex) {
                
            }
        }


        return $retval;
    }

    public function noop() {



        $retval = "";

        $user = $this->getCurrentUser();
        if ($user !== NULL) {

            $retval = (new JWTUtils($this->config['secret']))->createToken($user->getEmail());
        }


        return $retval;
    }

    public function getAllUsers() {
        $users = array();
        $currentuser = NULL;
        $counter = 0;
        $retval = array();

        if ($this->getCurrentUser()->getRole()->getId() !== 1) {


            $currentuser = $this->em->getRepository('Users')->find($this->getCurrentUser()->getId());
        }


        if ($this->getCurrentUser()->getRole()->getId() === 1) {
            $users = $this->em->getRepository('Users')->findAll();
        } else if ($this->getCurrentUser()->getRole()->getId() === 3) {

            $users = $this->em->getRepository('DeviceUser')->findBy(array('tutor' => $this->getCurrentUser()->getId()));
            $counter = count($users);
            for ($i = 0; $i < $counter; $i++) {


                $users[$i] = $this->em->getRepository('Users')->find($users[$i]->getId()->getId());
            }
        }

        if ($currentuser !== NULL) {

            $users[] = $currentuser;
        }

        $counter = count($users);
        for ($i = 0; $i < $counter; $i++) {

            $retval[$i] = $this->getAccountDTO($users[$i]);
        }


        return $retval;
    }

    public function getUserById($id) {


        $currentuser = NULL;
        $retval = NULL;

        $id = (int) $id;

        if ($this->getCurrentUser()->getRole()->getId() === 1) {
            $retval = $this->em->getRepository('Users')->find($id);
        } else if (($this->getCurrentUser()->getRole()->getId() === 2 || $this->getCurrentUser()->getRole()->getId() === 4) && $this->getCurrentUser()->getId() === $id) {
            $retval = $this->em->getRepository('Users')->find($id);
        } else if ($this->getCurrentUser()->getRole()->getId() === 3) {
            if ((int) $this->getCurrentUser()->getId() == (int) $id) {
                $retval = $this->em->getRepository('Users')->find($id);
            } else {
                $retval = $this->em->getRepository('DeviceUser')->findOneBy(array('id' => $id, 'tutor' => $this->getCurrentUser()->getId()));

                if ($retval !== NULL) {
                    $retval = $retval->getId();
                }
            }
        }


        if ($retval !== NULL) {
            $retval = $this->getAccountDTO($retval);
        }

        return $retval;
    }

    public function addUser($user) {

        $account = NULL;
        $account2 = NULL;
        $role = NULL;
        $address = NULL;
        $userphones = NULL;
        $deviceusrmobile = NULL;
        $tutor = NULL;
        $retval = FALSE;

        if ($this->getCurrentUser()->getRole()->getId() === 1) {
            $role = $this->getRole($user->role);
        } else {
            $role = $this->getRole(2);
        }
        $account = new \Users();
        $account->setEmail($user->email);
        $account->setPassword(strtoupper(hash("sha256", $user->password)));
        $account->setRole($role);

        if ($user->role === 1) {

            $account2 = new \Admin();
            $account2->setId($account);
            $account2->setName($user->name);
            $account2->setLastname($user->lastname);
        } else if ($user->role === 2 || $this->getCurrentUser()->getRole()->getId() === 3) {
            $account2 = new \Deviceuser();
            $account2->setId($account);
            $account2->setName($user->name);
            $account2->setLastname($user->lastname);
            $account2->setImage($user->image);
            $account2->setImageformat("image/jpeg");
            $account2->setPublichealtinfo($user->publichealtinfo);

            if ($this->getCurrentUser()->getRole()->getId() === 3) {

                $tutor = $this->em->getRepository('Tutor')->find($this->getCurrentUser()->getId());
            } else {

                $tutor = $this->em->getRepository('Tutor')->find($user->tutor);
            }
            $account2->setTutor($tutor);
            $userphones = new \Userphones();
            $userphones->setPhone($user->phone);
            $userphones->setDescription($user->descriptionphone);
            $userphones->setUser($account);
            $deviceusrmobile = new \Deviceusermobile();
            $deviceusrmobile->setMobilename($user->descriptionphone);
            $deviceusrmobile->setBaterystatus(100);
            $deviceusrmobile->setPhonenumber($userphones);
            $deviceusrmobile->setUser($account2);
        } else if ($user->role === 3) {
            $account2 = new \Tutor();
            $account2->setId($account);
            $account2->setName($user->name);
            $account2->setLastname($user->lastname);
            $address = new \Useraddresses();
            $address->setUser($account);
            $address->setAddress($user->address);
            $address->setCity($user->city);
            $address->setCountry($user->country);
            $address->setState($user->state);
            $address->setPostalcode($user->postalcode);
            $address->setUser($account);
            $userphones = new \Userphones();
            $userphones->setPhone($user->phone);
            $userphones->setDescription($user->descriptionphone);
            $userphones->setUser($account);
        } else if ($user->role === 4) {


            $account2 = new \Enlosure();
            $account2->setId($account);
            $account2->setName($user->name);
            $account2->setType($this->getEnclosureType($user->enclosuretype));
            $address = new \Useraddresses();
            $address->setUser($account);
            $address->setAddress($user->address);
            $address->setCity($user->city);
            $address->setCountry($user->country);
            $address->setState($user->state);
            $address->setPostalcode($user->postalcode);
            $address->setUser($account);
            $userphones = new \Userphones();
            $userphones->setPhone($user->phone);
            $userphones->setDescription($user->descriptionphone);
            $userphones->setUser($account);
        }
        $this->em->beginTransaction();

        try {

            $this->em->persist($account);
            $this->em->persist($account2);

            if ($user->role == 2 || $this->getCurrentUser()->getRole()->getId() === 3) {
                $this->em->persist($userphones);
                $this->em->persist($deviceusrmobile);
            } else if ($user->role == 3) {
                $this->em->persist($address);
                $this->em->persist($userphones);
            } else if ($user->role == 4) {
                $this->em->persist($address);
                $this->em->persist($userphones);
            }
            $this->em->flush();
            $this->em->commit();
            $retval = TRUE;
        } catch (Exception $ex) {
            $this->em->rollback();
            throw $ex;
        }


        return $retval;
    }

    public function updateUser($id, $user) {

        $account = NULL;
        $account2 = NULL;
        $address = NULL;
        $userphones = NULL;
        $deviceusrmobile = NULL;
        $enclosuretype = NULL;
        $retval = FALSE;


        $account = $this->getUserById($id);

        if ($account != NULL) {

            $account = $this->em->getRepository('Users')->find($id);

            if ($account->getRole()->getId() >= 1 && $account->getRole()->getId() <= 4) {


                $account->setPassword(strtoupper(hash("sha256", $user->password)));


                if ($account->getRole()->getId() === 1) {

                    $account2 = $this->em->getRepository('Admin')->find($id);
                    $account2->setName($user->name);
                    $account2->setLastname($user->lastname);
                } else if ($account->getRole()->getId() === 2) {

                    $account2 = $this->em->getRepository('Deviceuser')->find($id);
                    $userphones = $this->em->getRepository('UserPhones')->findOneBy(array('user' => $account->getId()));
                    $deviceusrmobile = $this->em->getRepository('Deviceusermobile')->findOneBy(array('user' => $account->getId()));
                    $account2->setName($user->name);
                    $account2->setLastname($user->lastname);
                    $account2->setPublichealtinfo($user->publichealtinfo);
                    $account2->setImage($user->image);
                    $account2->setImageformat('image/jpeg');

                    if ($this->getCurrentUser()->getRole()->getId() === 1 || $this->getCurrentUser()->getRole()->getId() === 3) {
                        $userphones->setPhone($user->phone);
                        $userphones->setDescription($user->descriptionphone);
                        $deviceusrmobile->setMobilename($user->descriptionphone);
                    }
                } else if ($account->getRole()->getId() === 3) {
                    $account2 = $this->em->getRepository('Tutor')->find($id);
                    $userphones = $this->em->getRepository('UserPhones')->findOneBy(array('user' => $account->getId()));
                    $address = $this->em->getRepository('Useraddresses')->findOneBy(array('user' => $account->getId()));
                    $account2->setName($user->name);
                    $account2->setLastname($user->lastname);
                    $userphones->setPhone($user->phone);
                    $userphones->setDescription($user->descriptionphone);
                    $address->setAddress($user->address);
                    $address->setCity($user->city);
                    $address->setCountry($user->country);
                    $address->setPostalcode($user->postalcode);
                    $address->setState($user->state);
                } else if ($account->getRole()->getId() === 4) {
                    $account2 = $this->em->getRepository('Enlosure')->find($id);
                    $userphones = $this->em->getRepository('UserPhones')->findOneBy(array('user' => $account->getId()));
                    $address = $this->em->getRepository('Useraddresses')->findOneBy(array('user' => $account->getId()));
                    $account2->setName($user->name);
                    $account2->setType($this->getEnclosureType($user->enclosuretype));
                    $userphones->setPhone($user->phone);
                    $userphones->setDescription($user->descriptionphone);
                    $address->setAddress($user->address);
                    $address->setCity($user->city);
                    $address->setCountry($user->country);
                    $address->setPostalcode($user->postalcode);
                    $address->setState($user->state);
                }

                try {

                    $this->em->beginTransaction();
                    $this->em->flush();
                    $this->em->commit();
                    $retval = TRUE;
                } catch (\Exception $e) {
                    try {
                        $this->em->rollback();
                    } catch (\Exception $e2) {
                        
                    }
                    throw $e;
                }
            }
        }
        return $retval;
    }

    public function deleteUser($id) {

        $account = NULL;
        $retval = FALSE;


        $account = $this->getUserById($id);

        if ($account != NULL) {

            $account = $this->em->getRepository('Users')->find($id);

            if ($account->getRole()->getId() >= 1 && $account->getRole()->getId() <= 4) {
                if ($account->getRole()->getId() === 1) {

                    if ($this->getAdminCount() <= 1) {

                        throw new \Exception('admin can not delete');
                    }
                } else if ($account->getRole()->getId() === 3) {

                    if ($this->getTutorDevicesUsers($account->getId()) >= 1) {

                        throw new \Exception('tutor can not delete');
                    }
                }

                try {

                    $this->em->beginTransaction();
                    $this->em->remove($account);
                    $this->em->flush();
                    $this->em->commit();
                    $retval = TRUE;
                } catch (\Exception $e) {
                    try {
                        $this->em->rollback();
                    } catch (\Exception $e2) {
                        
                    }
                    throw $e;
                }
            }
        }
        return $retval;
    }

    public function getAllRoles() {

        $counter = 0;
        $roles = array();
        $retval = array();


        $roles = $this->em->getRepository('Role')->findAll();
        $counter = count($roles);
        for ($i = 0; $i < $counter; $i++) {
            $retval[$i] = new RoleDTO($roles[$i]->getId(), $roles[$i]->getRole());
        }


        return $retval;
    }

    private function getAccountDTO($user) {

        $user2 = NULL;
        $userphone = NULL;
        $useraddres = NULL;
        $retval = NULL;


        if ($user->getRole()->getId() === 1) {

            $user2 = $this->em->getRepository('Admin')->find($user->getId());
            $retval = new AccountDTO($user->getId(), $user->getEmail(), $user->getRole()->getId(), '', $user2->getName(), $user2->getLastname(), '', '', '', '', '', '', '', '', 0, 0);
        } else if ($user->getRole()->getId() === 2) {

            $user2 = $this->em->getRepository('Deviceuser')->find($user->getId());
            $userphone = $this->em->getRepository('Userphones')->findOneBy(array('user' => $user->getId()));

            if ($userphone === NULL) {

                $userphone = new \Userphones();
            }


            $retval = new AccountDTO($user->getId(), $user->getEmail(), $user->getRole()->getId(), $user2->getPublichealtinfo(), $user2->getName(), $user2->getLastname(), $user2->getImage(), $userphone->getPhone(), $userphone->getDescription(), '', '', '', '', '', 0, $user2->getTutor()->getId()->getId());
        } else if ($user->getRole()->getId() === 3) {

            $user2 = $this->em->getRepository('Tutor')->find($user->getId());
            $userphone = $this->em->getRepository('Userphones')->findOneBy(array('user' => $user->getId()));
            $useraddres = $this->em->getRepository('Useraddresses')->findOneBy(array('user' => $user->getId()));

            if ($userphone === NULL) {

                $userphone = new \Userphones();
            }

            if ($useraddres === NULL) {

                $useraddres = new \Useraddresses();
            }


            $retval = new AccountDTO($user->getId(), $user->getEmail(), $user->getRole()->getId(), '', $user2->getName(), $user2->getLastname(), '', $userphone->getPhone(), $userphone->getDescription(), $useraddres->getAddress(), $useraddres->getCountry(), $useraddres->getCity(), $useraddres->getState(), $useraddres->getPostalcode(), 0, 0);
        } else if ($user->getRole()->getId() === 4) {

            $user2 = $this->em->getRepository('Enlosure')->find($user->getId());
            $userphone = $this->em->getRepository('Userphones')->findOneBy(array('user' => $user->getId()));
            $useraddres = $this->em->getRepository('Useraddresses')->findOneBy(array('user' => $user->getId()));

            if ($userphone === NULL) {

                $userphone = new \Userphones();
            }

            if ($useraddres === NULL) {

                $useraddres = new \Useraddresses();
            }

            $retval = new AccountDTO($user->getId(), $user->getEmail(), $user->getRole()->getId(), '', $user2->getName(), '', '', $userphone->getPhone(), $userphone->getDescription(), $useraddres->getAddress(), $useraddres->getCountry(), $useraddres->getCity(), $useraddres->getState(), $useraddres->getPostalcode(), $user2->getType()->getId(), 0);
        }


        return $retval;
    }

    private function getRole($role) {

        $retval = NULL;
        $retval = $this->em->getRepository('Role')->find($role);
        return $retval;
    }

    private function getEnclosureType($enclosuretype) {

        $retval = NULL;
        $retval = $this->em->getRepository('EnclosureType')->find($enclosuretype);
        return $retval;
    }

    private function getAdminCount() {
        $counter = 0;

        $counter = count($this->em->getRepository('Users')->findBy(array('role' => 1)));
        return $counter;
    }

    private function getTutorDevicesUsers($id) {
        $counter = 0;

        $counter = count($this->em->getRepository('DeviceUser')->findBy(array('tutor' => $id)));
        return $counter;
    }

}
