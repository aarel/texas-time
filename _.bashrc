# ~/.bashrc: executed by bash(1) for non-login shells.
# see /usr/share/doc/bash/examples/startup-files (in the package bash-doc)
# for examples

# If not running interactively, don't do anything
case $- in
    *i*) ;;
      *) return;;
esac

# don't put duplicate lines or lines starting with space in the history.
# See bash(1) for more options
HISTCONTROL=ignoreboth

# append to the history file, don't overwrite it
shopt -s histappend

# for setting history length see HISTSIZE and HISTFILESIZE in bash(1)
HISTSIZE=1000
HISTFILESIZE=2000

# check the window size after each command and, if necessary,
# update the values of LINES and COLUMNS.
shopt -s checkwinsize

# If set, the pattern "**" used in a pathname expansion context will
# match all files and zero or more directories and subdirectories.
#shopt -s globstar

# make less more friendly for non-text input files, see lesspipe(1)
[ -x /usr/bin/lesspipe ] && eval "$(SHELL=/bin/sh lesspipe)"

# set variable identifying the chroot you work in (used in the prompt below)
if [ -z "${debian_chroot:-}" ] && [ -r /etc/debian_chroot ]; then
    debian_chroot=$(cat /etc/debian_chroot)
fi

# set a fancy prompt (non-color, unless we know we "want" color)
case "$TERM" in
    xterm-color|*-256color) color_prompt=yes;;
esac

# uncomment for a colored prompt, if the terminal has the capability; turned
# off by default to not distract the user: the focus in a terminal window
# should be on the output of commands, not on the prompt
#force_color_prompt=yes

if [ -n "$force_color_prompt" ]; then
    if [ -x /usr/bin/tput ] && tput setaf 1 >&/dev/null; then
	# We have color support; assume it's compliant with Ecma-48
# 	# (ISO/IEC-6429). (Lack of such support is extremely rare, and such
# 	# a case would tend to support setf rather than setaf.)
	color_prompt=yes
    else
	color_prompt=
    fi
fi
 
if [ "$color_prompt" = yes ]; then
#     PS1='${debian_chroot:+($debian_chroot)}\[\033[01;32m\]\u@\h\[\033[00m\]:\[\033[01;34m\]\w\[\033[00m\]\$ '
    PS1='${debian_chroot:+($debian_chroot)}\[\033[01;32m\]\u@\h\[\033[00m\]:\[\033[01;34m\]\W\[\033[00m\]\$ '
else
#     PS1='${debian_chroot:+($debian_chroot)}\u@\h:\w\$ '
    PS1='${debian_chroot:+($debian_chroot)}\u@\h:\W\$ '
fi
unset color_prompt force_color_prompt

# If this is an xterm set the title to user@host:dir
case "$TERM" in
xterm*|rxvt*)
#     PS1="\[\e]0;${debian_chroot:+($debian_chroot)}\u@\h: \w\a\]$PS1"
    PS1="\[\e]0;${debian_chroot:+($debian_chroot)}\u@\h: \W\a\]$PS1"
    ;;
*)
    ;;
esac

# enable color support of ls and also add handy aliases
if [ -x /usr/bin/dircolors ]; then
    test -r ~/.dircolors && eval "$(dircolors -b ~/.dircolors)" || eval "$(dircolors -b)"
    alias ls='ls --color=auto'
    #alias dir='dir --color=auto'
    #alias vdir='vdir --color=auto'

    alias grep='grep --color=auto'
    alias fgrep='fgrep --color=auto'
    alias egrep='egrep --color=auto'
fi

# colored GCC warnings and errors
#export GCC_COLORS='error=01;31:warning=01;35:note=01;36:caret=01;32:locus=01:quote=01'

# some more ls aliases
alias ll='ls -alF'
alias la='ls -A'
alias l='ls -CF'

# Add an "alert" alias for long running commands.  Use like so:
#   sleep 10; alert
alias alert='notify-send --urgency=low -i "$([ $? = 0 ] && echo terminal || echo error)" "$(history|tail -n1|sed -e '\''s/^\s*[0-9]\+\s*//;s/[;&|]\s*alert$//'\'')"'

# Alias definitions.
# You may want to put all your additions into a separate file like
# ~/.bash_aliases, instead of adding them here directly.
# See /usr/share/doc/bash-doc/examples in the bash-doc package.

if [ -f ~/.bash_aliases ]; then
    . ~/.bash_aliases
fi

# enable programmable completion features (you don't need to enable
# this, if it's already enabled in /etc/bash.bashrc and /etc/profile
# sources /etc/bash.bashrc).
if ! shopt -oq posix; then
  if [ -f /usr/share/bash-completion/bash_completion ]; then
    . /usr/share/bash-completion/bash_completion
  elif [ -f /etc/bash_completion ]; then
    . /etc/bash_completion
  fi
fi
alias python=python3
alias pip=pip3

# --- Listing files ---
alias ls='ls --color=auto'
alias ll='ls -laFh --color=auto'
alias la='ls -A'
alias l='ls -CF'

# --- Networking / System info ---
alias myip='curl -s ifconfig.me'
alias ports='netstat -tulnp 2>/dev/null | less'
alias pingg='ping google.com'
alias flushdns='sudo systemd-resolve --flush-caches && echo "✅ DNS cache flushed."'
alias wget='wget -c'
alias curlget='curl -O'
alias speedtest='speedtest-cli'
alias traceroute='traceroute -I'
alias nslookup='nslookup -type=any'
alias nmapscan='nmap -sS -sV -O'
alias netdiscover='netdiscover -r'
alias ipinfo='curl ipinfo.io'
alias dig='dig +nocmd +noall +answer'
alias sshcopy='ssh-copy-id'

# --- SSH and FTP shortcuts ---
alias sshconnect='ssh -o StrictHostKeyChecking=no'
alias ftpconnect='ftp -p'
alias ftpsconnect='ftp -p -z ssl'
alias sftpconnect='sftp -o StrictHostKeyChecking=no'
alias sftpsconnect='sftp -o StrictHostKeyChecking=no -o Protocol=TLSv1.2'
alias scpconnect='scp -o StrictHostKeyChecking=no'
alias rsyncconnect='rsync -e "ssh -o StrictHostKeyChecking=no"'
alias sshtunnel='ssh -L'
alias sshreverse='ssh -R'

# --- SSH Key Generation ---
alias sshkeygen='ssh-keygen -t rsa -b 4096 -C "
$(whoami)@$(hostname)"'
alias sshkeygened25519='ssh-keygen -t ed25519 -C "$(whoami)@$(hostname)"'
alias sshkeygenecdsa='ssh-keygen -t ecdsa -b 521 -C "$(whoami)@$(hostname)"'
alias sshkeygenrsa='ssh-keygen -t rsa -b 8192 -C "$(whoami)@$(hostname)"'
alias sshkeygenhelp='echo "Usage: sshkeygen[algorithm], where [algorithm] can be ed25519, ecdsa, rsa"'
alias sshkeygenall='ssh-keygen -t ed25519 -C "$(whoami)@$(hostname)" && ssh-keygen -t ecdsa -b 521 -C "$(whoami)@$(hostname)" && ssh-keygen -t rsa -b 8192 -C "$(whoami)@$(hostname)" && echo "✅ All SSH keys generated."'
alias sshkeygenlist='ls ~/.ssh/id_*'
alias sshkeygenhelpall='echo "Available commands: sshkeygened25519, sshkeygenecdsa, sshkeygenrsa, sshkeygenall, sshkeygenlist"'
alias sshkeygeninfo='echo "SSH Key Generation Aliases:
- sshkeygened25519: Generate an Ed25519 SSH key.
- sshkeygenecdsa: Generate an ECDSA SSH key with 521 bits.
- sshkeygenrsa: Generate an RSA SSH key with 8192 bits.
- sshkeygenall: Generate all three types of SSH keys.
- sshkeygenlist: List all generated SSH keys.
- sshkeygenhelpall: Show all available SSH key generation commands."'

# --- Search helpers ---
alias f='find . -iname'
alias grep='grep --color=auto'

# --- Quality of life ---
alias please='sudo $(fc -ln -1)'  # rerun last command with sudo
alias hist='history | tail -n 20'
alias dt='date +"%Y-%m-%d %H:%M:%S"'

# --- Git shortcuts ---
alias gs='git status -sb'
alias ga='git add .'
alias gc='git commit -m'
alias gpush='git push'
alias gpull='git pull'
alias gl='git log --oneline --graph --decorate --all'
alias gco='git checkout'
alias gb='git branch'

# --- System helpers ---
alias clr='clear'
alias editbash='notepad ~/.bashrc'
alias reloadbash='source ~/.bashrc && echo "✅ Bash config reloaded."'
alias mkdircd='mkdir -p "$1" && cd "$1"'
alias cdf='cd ~/Documents/Files'

export coding="/mnt/c/Users/aarel/Documents/coding/"
