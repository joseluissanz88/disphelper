<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Enclosurereminder
 *
 * @ORM\Table(name="enclosurereminder", indexes={@ORM\Index(name="enclosure", columns={"enclosure"}), @ORM\Index(name="deviceusermobile", columns={"deviceusermobile"})})
 * @ORM\Entity
 */
class Enclosurereminder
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
     * @ORM\Column(name="reminder", type="string", length=500, nullable=false)
     */
    private $reminder;

    /**
     * @var \Deviceusermobile
     *
     * @ORM\ManyToOne(targetEntity="Deviceusermobile")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="deviceusermobile", referencedColumnName="id")
     * })
     */
    private $deviceusermobile;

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
     * Set reminder.
     *
     * @param string $reminder
     *
     * @return Enclosurereminder
     */
    public function setReminder($reminder)
    {
        $this->reminder = $reminder;

        return $this;
    }

    /**
     * Get reminder.
     *
     * @return string
     */
    public function getReminder()
    {
        return $this->reminder;
    }

    /**
     * Set deviceusermobile.
     *
     * @param \Deviceusermobile|null $deviceusermobile
     *
     * @return Enclosurereminder
     */
    public function setDeviceusermobile(\Deviceusermobile $deviceusermobile = null)
    {
        $this->deviceusermobile = $deviceusermobile;

        return $this;
    }

    /**
     * Get deviceusermobile.
     *
     * @return \Deviceusermobile|null
     */
    public function getDeviceusermobile()
    {
        return $this->deviceusermobile;
    }

    /**
     * Set enclosure.
     *
     * @param \Enlosure|null $enclosure
     *
     * @return Enclosurereminder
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
