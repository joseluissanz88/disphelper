<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Deviceusermobile
 *
 * @ORM\Table(name="deviceusermobile", uniqueConstraints={@ORM\UniqueConstraint(name="mobilename", columns={"mobilename", "user"})}, indexes={@ORM\Index(name="user", columns={"user"}), @ORM\Index(name="phonenumber", columns={"phonenumber"})})
 * @ORM\Entity
 */
class Deviceusermobile
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="mobilename", type="string", length=55, nullable=false)
     */
    private $mobilename;

    /**
     * @var int
     *
     * @ORM\Column(name="baterystatus", type="integer", nullable=false)
     */
    private $baterystatus;

    /**
     * @var \Deviceuser
     *
     * @ORM\ManyToOne(targetEntity="Deviceuser")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="user", referencedColumnName="id")
     * })
     */
    private $user;

    /**
     * @var \Userphones
     *
     * @ORM\ManyToOne(targetEntity="Userphones")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="phonenumber", referencedColumnName="id")
     * })
     */
    private $phonenumber;



    /**
     * Get id.
     *
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set mobilename.
     *
     * @param string $mobilename
     *
     * @return Deviceusermobile
     */
    public function setMobilename($mobilename)
    {
        $this->mobilename = $mobilename;

        return $this;
    }

    /**
     * Get mobilename.
     *
     * @return string
     */
    public function getMobilename()
    {
        return $this->mobilename;
    }

    /**
     * Set baterystatus.
     *
     * @param int $baterystatus
     *
     * @return Deviceusermobile
     */
    public function setBaterystatus($baterystatus)
    {
        $this->baterystatus = $baterystatus;

        return $this;
    }

    /**
     * Get baterystatus.
     *
     * @return int
     */
    public function getBaterystatus()
    {
        return $this->baterystatus;
    }

    /**
     * Set user.
     *
     * @param \Deviceuser|null $user
     *
     * @return Deviceusermobile
     */
    public function setUser(\Deviceuser $user = null)
    {
        $this->user = $user;

        return $this;
    }

    /**
     * Get user.
     *
     * @return \Deviceuser|null
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * Set phonenumber.
     *
     * @param \Userphones|null $phonenumber
     *
     * @return Deviceusermobile
     */
    public function setPhonenumber(\Userphones $phonenumber = null)
    {
        $this->phonenumber = $phonenumber;

        return $this;
    }

    /**
     * Get phonenumber.
     *
     * @return \Userphones|null
     */
    public function getPhonenumber()
    {
        return $this->phonenumber;
    }
}
