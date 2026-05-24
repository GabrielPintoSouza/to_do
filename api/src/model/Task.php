<?php

namespace todo\model;

use DateTime;
use InvalidArgumentException;

class Task
{
    private int $id;
    private string $title;
    private DateTime $date;
    private string $description;

    public function __construct(string $title, DateTime|string $date, string $description, ?int $id= null)
    {
        $this->setTitle($title)->setDate($date)->setDescription($description);

        if(!is_null($id))
            $this->setId($id);
    }

    public function setTitle(string $title): Task
    {
        $title = trim($title);

        if (strlen($title) < 1 || strlen($title) > 255)
            throw new InvalidArgumentException('The title is outside the size limits');

        $this->title = $title;
        return $this;
    }

    public function setDescription(string $description): Task
    {
        $description = trim($description);

        if (strlen($description) < 1 || strlen($description) > 255)
            throw new InvalidArgumentException('The description is outside the size limits');

        $this->description = $description;
        return $this;
    }

    function setDate(DateTime|string $date):Task{
        if(!($date instanceof DateTime)){
            $dateArray = explode('-', $date);

            $year = $dateArray[0];
            $month = $dateArray[1];
            $day = $dateArray[2];

            if(!checkdate($month, $day, $year))
                throw new InvalidArgumentException('The date is invalid');

            $date = new DateTime($date);
        }

        $this->date = $date;
        return $this;
    }

    public function setId(int $id):Task{
        if($id < 1)
            throw new InvalidArgumentException('The id is invalid.');

        $this->id = $id;

        return $this;
    }

    public function getTitle():string{
        return $this->title;
    }

    public function getDescription():string{
        return $this->description;
    }

    public function getDate():DateTime{
        return $this->date;
    }

    public function getId():int{
        return $this->id;
    }
}
