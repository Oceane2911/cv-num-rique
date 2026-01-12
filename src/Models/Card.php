<?php

namespace Models;

use Exception;
use PDO;

class Card extends Database
{
	private $id;
	private $photo;
	private $title;
	private $presentation;
	private $linkPage;
	private $linkGithub;

	public function getPhoto()
	{
		return $this->photo;
	}

	public function getTitle()
	{
		return $this->title;
	}

	public function getPresentation()
	{
		return $this->presentation;
	}
	public function getLinkPage()
	{
		return $this->linkPage;
	}
	public function getLinkGithub()
	{
		return $this->linkGithub;
	}

	public function getAll()
    {
        $sql = "SELECT * FROM `card`";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
	
}
