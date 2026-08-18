-- Seed core data

INSERT INTO `roles` (`name`,`description`) VALUES
('Administrator','Full system access'),
('Supervisor','Supervisor with department scope'),
('Employee','Regular employee');

INSERT INTO `task_statuses` (`name`,`color`) VALUES
('Pending','#f0ad4e'),
('In Progress','#5bc0de'),
('Completed','#5cb85c'),
('On Hold','#777777'),
('Cancelled','#d9534f'),
('Overdue','#d9534f');

INSERT INTO `priorities` (`name`,`severity`) VALUES
('Low',1),
('Medium',2),
('High',3),
('Critical',4);

-- Initialize counters for current year
INSERT INTO `counters` (`name`,`last_value`)
VALUES (CONCAT('task_seq_', YEAR(CURDATE())), 0)
ON DUPLICATE KEY UPDATE `last_value`=`last_value`;
