<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Deviceuser
 *
 * @ORM\Table(name="deviceuser", indexes={@ORM\Index(name="deviceuser_ibfk_2", columns={"tutor"})})
 * @ORM\Entity
 */
class Deviceuser
{
    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=55, nullable=false)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="lastname", type="string", length=55, nullable=false)
     */
    private $lastname;

    /**
     * @var string
     *
     * @ORM\Column(name="publichealtinfo", type="text", length=0, nullable=false)
     */
    private $publichealtinfo;

    /**
     * @var string
     *
     * @ORM\Column(name="image", type="text", length=0, nullable=false)
     */
    private $image;

    /**
     * @var string
     *
     * @ORM\Column(name="imageformat", type="string", length=50, nullable=false)
     */
    private $imageformat;

    /**
     * @var \Users
     *
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     * @ORM\OneToOne(targetEntity="Users")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id", referencedColumnName="id")
     * })
     */
    private $id;

    /**
     * @var \Tutor
     *
     * @ORM\ManyToOne(targetEntity="Tutor")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="tutor", referencedColumnName="id")
     * })
     */
    private $tutor;



    /**
     * Set name.
     *
     * @param string $name
     *
     * @return Deviceuser
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name.
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set lastname.
     *
     * @param string $lastname
     *
     * @return Deviceuser
     */
    public function setLastname($lastname)
    {
        $this->lastname = $lastname;

        return $this;
    }

    /**
     * Get lastname.
     *
     * @return string
     */
    public function getLastname()
    {
        return $this->lastname;
    }

    /**
     * Set publichealtinfo.
     *
     * @param string $publichealtinfo
     *
     * @return Deviceuser
     */
    public function setPublichealtinfo($publichealtinfo)
    {
        $this->publichealtinfo = $publichealtinfo;

        return $this;
    }

    /**
     * Get publichealtinfo.
     *
     * @return string
     */
    public function getPublichealtinfo()
    {
        return $this->publichealtinfo;
    }

    /**
     * Set image.
     *
     * @param string $image
     *
     * @return Deviceuser
     */
    public function setImage($image)
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Get image.
     *
     * @return string
     */
    public function getImage()
    {
        return $this->image;
    }

    /**
     * Set imageformat.
     *
     * @param string $imageformat
     *
     * @return Deviceuser
     */
    public function setImageformat($imageformat)
    {
        $this->imageformat = $imageformat;

        return $this;
    }

    /**
     * Get imageformat.
     *
     * @return string
     */
    public function getImageformat()
    {
        return $this->imageformat;
    }

    /**
     * Set id.
     *
     * @param \Users $id
     *
     * @return Deviceuser
     */
    public function setId(\Users $id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get id.
     *
     * @return \Users
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set tutor.
     *
     * @param \Tutor|null $tutor
     *
     * @return Deviceuser
     */
    public function setTutor(\Tutor $tutor = null)
    {
        $this->tutor = $tutor;

        return $this;
    }

    /**
     * Get tutor.
     *
     * @return \Tutor|null
     */
    public function getTutor()
    {
        return $this->tutor;
    }
}
