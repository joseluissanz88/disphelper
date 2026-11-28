<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Enclosurerouter
 *
 * @ORM\Table(name="enclosurerouter", uniqueConstraints={@ORM\UniqueConstraint(name="eth0mac", columns={"eth0mac"}), @ORM\UniqueConstraint(name="wlan0mac", columns={"wlan0mac"})}, indexes={@ORM\Index(name="enclosure", columns={"enclosure"})})
 * @ORM\Entity
 */
class Enclosurerouter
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
     * @ORM\Column(name="eth0mac", type="string", length=17, nullable=false)
     */
    private $eth0mac;

    /**
     * @var string
     *
     * @ORM\Column(name="wlan0mac", type="string", length=17, nullable=false)
     */
    private $wlan0mac;

    /**
     * @var string
     *
     * @ORM\Column(name="SSID", type="string", length=25, nullable=false)
     */
    private $ssid;

    /**
     * @var string
     *
     * @ORM\Column(name="password", type="string", length=25, nullable=false)
     */
    private $password;

    /**
     * @var \Enlosure
     *
     * @ORM\ManyToOne(targetEntity="Enlosure")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="enclosure", referencedColumnName="id")
     * })
     */
    private $enclosure;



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
     * Set eth0mac.
     *
     * @param string $eth0mac
     *
     * @return Enclosurerouter
     */
    public function setEth0mac($eth0mac)
    {
        $this->eth0mac = $eth0mac;

        return $this;
    }

    /**
     * Get eth0mac.
     *
     * @return string
     */
    public function getEth0mac()
    {
        return $this->eth0mac;
    }

    /**
     * Set wlan0mac.
     *
     * @param string $wlan0mac
     *
     * @return Enclosurerouter
     */
    public function setWlan0mac($wlan0mac)
    {
        $this->wlan0mac = $wlan0mac;

        return $this;
    }

    /**
     * Get wlan0mac.
     *
     * @return string
     */
    public function getWlan0mac()
    {
        return $this->wlan0mac;
    }

    /**
     * Set ssid.
     *
     * @param string $ssid
     *
     * @return Enclosurerouter
     */
    public function setSsid($ssid)
    {
        $this->ssid = $ssid;

        return $this;
    }

    /**
     * Get ssid.
     *
     * @return string
     */
    public function getSsid()
    {
        return $this->ssid;
    }

    /**
     * Set password.
     *
     * @param string $password
     *
     * @return Enclosurerouter
     */
    public function setPassword($password)
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Get password.
     *
     * @return string
     */
    public function getPassword()
    {
        return $this->password;
    }

    /**
     * Set enclosure.
     *
     * @param \Enlosure|null $enclosure
     *
     * @return Enclosurerouter
     */
    public function setEnclosure(\Enlosure $enclosure = null)
    {
        $this->enclosure = $enclosure;

        return $this;
    }

    /**
     * Get enclosure.
     *
     * @return \Enlosure|null
     */
    public function getEnclosure()
    {
        return $this->enclosure;
    }
}
